<?php

namespace Payever\Tests\Unit\Payever\Core\Authorization;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Authorization\OauthTokenProvider;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\RequestEntity\AuthenticationRequest;
use Payever\Sdk\Core\Http\Client\HttpClient;
use Payever\Sdk\Core\Http\Client\HttpResponse;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingTokenStorage;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

/**
 * Covers OauthTokenProvider: token reuse, refresh and retrieval, invalidate() and the auth URL. No network access.
 *
 * @see \Payever\Sdk\Core\Authorization\OauthTokenProvider
 *
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
class OauthTokenProviderTest extends TestCase
{
    private const CLIENT_ID = 'test-client-id';
    private const CLIENT_SECRET = 'test-client-secret';
    private const BUSINESS_UUID = 'test-business-uuid';

    /** @var ClientConfiguration */
    private $configuration;

    /** @var RecordingTokenStorage */
    private $tokens;

    /**
     * Answers the token requests.
     *
     * @var QueueTransport
     */
    private $sender;

    /** @var OauthTokenProvider */
    private $provider;

    protected function setUp(): void
    {
        $this->configuration = new ClientConfiguration(self::CLIENT_ID, self::CLIENT_SECRET, self::BUSINESS_UUID);
        $this->tokens = new RecordingTokenStorage();
        $this->sender = new QueueTransport();
        $this->provider = $this->createProvider($this->configuration);
    }

    public function testObtainsNewTokenWhenNoneStored()
    {
        $this->sender->queue[] = $this->authResponse('new-access', 'new-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame('new-refresh', $token->getRefreshToken());
        $this->assertFalse($token->isExpired());
        $this->assertSame($token->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame(1, $this->tokens->writeCount);
        $this->assertSame(
            $token->getParams(),
            $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)
        );

        $this->assertCount(1, $this->sender->sent);
        $auth = $this->authRequestEntity(0);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $auth->getGrantType());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $auth->getScope());
        $this->assertSame(self::CLIENT_ID, $auth->getClientId());
        $this->assertSame(self::CLIENT_SECRET, $auth->getClientSecret());
        $this->assertSame('POST', $this->sender->sent[0]->getMethod());
        $this->assertSame(ApiClient::URL_LIVE . 'oauth/v2/token', $this->sender->sent[0]->getUrl());
    }

    public function testReusesValidToken()
    {
        $stored = $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, 'stored-access', time() - 60);

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame($stored->getParams(), $token->getParams());
        $this->assertSame('stored-access', $token->getAccessToken());
        $this->assertCount(0, $this->sender->sent);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testRefreshesExpiredRefreshableToken()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->assertTrue($stored->isExpired());
        $this->assertTrue($stored->isRefreshable());

        $this->sender->queue[] = $this->authResponse('refreshed-access', 'refreshed-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('refreshed-access', $token->getAccessToken());
        $this->assertSame('refreshed-refresh', $token->getRefreshToken());
        $this->assertFalse($token->isExpired());
        $this->assertSame(1, $this->tokens->writeCount);

        $this->assertCount(1, $this->sender->sent);
        $auth = $this->authRequestEntity(0);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_REFRESH_TOKEN, $auth->getGrantType());
        $this->assertSame('old-access-refresh', $auth->getRefreshToken());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $auth->getScope());
    }

    /**
     * The refresh requests the scope the token is stored under, regardless of the scope in the stored data.
     *
     * @param string|null $storedScope
     *
     * @dataProvider storedScopeDataProvider
     */
    public function testRefreshUsesRequestedScope($storedScope)
    {
        $stored = new OauthToken();
        $stored->setAccessToken('old-access')
            ->setRefreshToken('old-access-refresh')
            ->setScope($storedScope)
            ->setUpdatedAt(time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60);
        $this->tokens->storeToken($this->key(OauthTokenInterface::SCOPE_PAYMENT_INFO), $stored);

        $this->sender->queue[] = $this->authResponse(
            'refreshed-access',
            'refreshed-refresh',
            OauthTokenInterface::SCOPE_PAYMENT_INFO
        );

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertSame('refreshed-access', $token->getAccessToken());
        $this->assertCount(1, $this->sender->sent);
        $auth = $this->authRequestEntity(0);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_REFRESH_TOKEN, $auth->getGrantType());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_INFO, $auth->getScope());
    }

    /**
     * @return array
     */
    public static function storedScopeDataProvider()
    {
        return [
            'other scope' => [OauthTokenInterface::SCOPE_PAYMENT_ACTIONS],
            'no scope' => [null],
        ];
    }

    public function testRefreshTokenRequestScopeOverridesTokenScope()
    {
        $token = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->sender->queue[] = $this->authResponse('refreshed-access', 'r2');

        $this->provider->refreshTokenRequest($token, OauthTokenInterface::SCOPE_CREATE_PAYMENT);

        $this->assertSame(OauthTokenInterface::SCOPE_CREATE_PAYMENT, $this->authRequestEntity(0)->getScope());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $token->getScope());
    }

    public function testObtainsNewTokenWhenRefreshWindowPassed()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::REFRESH_TOKEN_LIFETIME - 60
        );
        $this->assertTrue($stored->isExpired());
        $this->assertFalse($stored->isRefreshable());

        $this->sender->queue[] = $this->authResponse('new-access', 'new-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertNotSame($stored, $token);
        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame($token->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->authRequestEntity(0)->getGrantType());
        $this->assertSame(1, $this->tokens->writeCount);
    }

    public function testObtainsNewTokenWhenStoredTokenHasNoRefreshToken()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $stored->setRefreshToken(null);
        $this->tokens->storeToken($this->key(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS), $stored);
        $this->assertTrue($stored->isExpired());
        $this->assertFalse($stored->isRefreshable());

        $this->sender->queue[] = $this->authResponse('new-access', 'new-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertNotSame($stored, $token);
        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame('new-refresh', $token->getRefreshToken());
        $this->assertSame($token->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertCount(1, $this->sender->sent, 'no refresh request, only one obtain request');
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->authRequestEntity(0)->getGrantType());
        $this->assertSame(1, $this->tokens->writeCount);
    }

    public function testTokensAreStoredPerScope()
    {
        $this->sender->queue[] = $this->authResponse('actions-access', 'r1');
        $this->sender->queue[] = $this->authResponse(
            'info-access',
            'r2',
            OauthTokenInterface::SCOPE_PAYMENT_INFO
        );

        $actions = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
        $info = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertNotSame($actions, $info);
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_INFO, $this->authRequestEntity(1)->getScope());
        $this->assertSame($actions->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame($info->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_INFO));

        // Both tokens are stored, so getting one again sends no request.
        $this->assertSame(
            $actions->getParams(),
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)->getParams()
        );
        $this->assertCount(2, $this->sender->sent);
    }

    public function testTokensAreStoredPerCredentialSet()
    {
        $stored = $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, 'first-access', time() - 60);
        $other = $this->createProvider(new ClientConfiguration('other-id', 'other-secret', self::BUSINESS_UUID));
        $this->sender->queue[] = $this->authResponse('other-access', 'other-refresh');

        $token = $other->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('other-access', $token->getAccessToken());
        $this->assertSame('other-id', $this->authRequestEntity(0)->getClientId());
        $this->assertSame($stored->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
    }

    public function testInvalidScopeIsRejectedWithoutRequest()
    {
        try {
            $this->provider->getToken('not_a_scope');
            $this->fail('InvalidArgumentException expected');
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame('Scope provided is not valid', $exception->getMessage());
        }

        $this->assertCount(0, $this->sender->sent);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testMissingCredentialsAreRejectedWithoutRequest()
    {
        $provider = $this->createProvider(new ClientConfiguration());

        try {
            $provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('ConfigurationException expected');
        } catch (ConfigurationException $exception) {
            $this->assertStringContainsString('credentials', $exception->getMessage());
        }

        $this->assertCount(0, $this->sender->sent);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    /**
     * If payever rejects the refresh (e.g. the refresh token was already used), a new token is obtained instead.
     */
    public function testRejectedRefreshFallsBackToObtainingNewToken()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->sender->respond(400, '{"error":"invalid_grant"}');
        $this->sender->queue[] = $this->authResponse('new-access', 'new-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame('new-refresh', $token->getRefreshToken());
        $this->assertFalse($token->isExpired());
        $this->assertSame($token->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame(
            'new-access',
            $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)['access_token']
        );
        $this->assertSame(1, $this->tokens->writeCount);

        $this->assertCount(2, $this->sender->sent);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_REFRESH_TOKEN, $this->authRequestEntity(0)->getGrantType());
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->authRequestEntity(1)->getGrantType());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $this->authRequestEntity(1)->getScope());
    }

    /**
     * A network error during the refresh is rethrown unchanged, and no new token is requested.
     */
    public function testRefreshTransportErrorIsPropagated()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $error = TransportException::fromCurlError(CURLE_OPERATION_TIMEDOUT, 'Operation timed out');
        $this->sender->throwException($error);

        try {
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('TransportException expected');
        } catch (TransportException $exception) {
            $this->assertSame($error, $exception);
        }

        $this->assertCount(1, $this->sender->sent);
        $this->assertSame($stored->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testFallbackObtainFailureIsPropagated()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->sender->respond(400, '{"error":"invalid_grant"}');
        $this->sender->respond(401, '{"error":"invalid_client"}');

        try {
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame(401, $exception->getCode());
            $this->assertStringContainsString('invalid_client', $exception->getMessage());
        }

        $this->assertCount(2, $this->sender->sent);
        $this->assertSame($stored->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertTrue($stored->isExpired());
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testObtainFailureIsPropagatedAndNothingStored()
    {
        $this->sender->respondError(401, 'Wrong credentials');

        try {
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame(401, $exception->getCode());
        }

        $this->assertNull($this->tokens->storedToken($this->key(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)));
        $this->assertSame([], $this->tokens->stored);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    /**
     * @param string $body A 2xx token response without a usable access token.
     *
     * @dataProvider responseWithoutAccessTokenDataProvider
     */
    public function testResponseWithoutAccessTokenIsRejectedAndNothingStored(string $body)
    {
        $this->sender->queue[] = (new HttpResponse())->setStatusCode(200)->setBody($body);

        try {
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame('payever returned no access token', $exception->getMessage());
            $this->assertStringNotContainsString('only-refresh', $exception->getMessage());
        }

        $this->assertCount(1, $this->sender->sent);
        $this->assertSame([], $this->tokens->stored);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    /**
     * @return array
     */
    public static function responseWithoutAccessTokenDataProvider()
    {
        return [
            'empty object' => ['{}'],
            'null token' => ['{"access_token":null,"expires_in":86400}'],
            'empty token' => ['{"access_token":"","refresh_token":"only-refresh"}'],
            'refresh token only' => ['{"refresh_token":"only-refresh","expires_in":86400}'],
        ];
    }

    /**
     * A refresh answered without a token is handled like a rejected refresh, so a new token is obtained.
     */
    public function testRefreshWithoutAccessTokenFallsBackToObtainingNewToken()
    {
        $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->sender->queue[] = (new HttpResponse())->setStatusCode(200)->setBody('{}');
        $this->sender->queue[] = $this->authResponse('new-access', 'new-refresh');

        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame($token->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertCount(2, $this->sender->sent);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_REFRESH_TOKEN, $this->authRequestEntity(0)->getGrantType());
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->authRequestEntity(1)->getGrantType());
    }

    public function testRefreshAndObtainWithoutAccessTokenKeepsStoredToken()
    {
        $stored = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $this->sender->queue[] = (new HttpResponse())->setStatusCode(200)->setBody('{}');
        $this->sender->queue[] = (new HttpResponse())->setStatusCode(200)->setBody('{}');

        try {
            $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame('payever returned no access token', $exception->getMessage());
        }

        $this->assertCount(2, $this->sender->sent);
        $this->assertSame($stored->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testInvalidateRemovesOnlyThisScopeOfThisCredentialSet()
    {
        $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_INFO, 'info-access', time() - 60);
        $actions = $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, 'actions-access', time() - 60);
        $otherKey = md5((new ClientConfiguration('other-id', 'other-secret'))->getHash()
            . OauthTokenInterface::SCOPE_PAYMENT_INFO);
        $otherStore = (new OauthToken())->setAccessToken('other-store-access')->setUpdatedAt(time() - 60);
        $this->tokens->storeToken($otherKey, $otherStore);

        $this->provider->invalidate(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertNull($this->tokens->storedToken($this->key(OauthTokenInterface::SCOPE_PAYMENT_INFO)));
        $this->assertSame($actions->getParams(), $this->storedParams(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertSame($otherStore->getParams(), $this->tokens->stored[$otherKey]);
        $this->assertSame(1, $this->tokens->writeCount);
        $this->assertArrayNotHasKey($this->key(OauthTokenInterface::SCOPE_PAYMENT_INFO), $this->tokens->stored);
        $this->assertCount(0, $this->sender->sent);
    }

    public function testGetTokenAfterInvalidateObtainsNewToken()
    {
        $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_INFO, 'stale-access', time() - 60);
        $this->sender->queue[] = $this->authResponse(
            'fresh-access',
            'fresh-refresh',
            OauthTokenInterface::SCOPE_PAYMENT_INFO
        );

        $this->provider->invalidate(OauthTokenInterface::SCOPE_PAYMENT_INFO);
        $token = $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertSame('fresh-access', $token->getAccessToken());
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->authRequestEntity(0)->getGrantType());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_INFO, $this->authRequestEntity(0)->getScope());
    }

    public function testInvalidateWithoutStoredTokenWritesNothing()
    {
        $this->provider->invalidate(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testObtainAndRefreshRequestsDoNotStore()
    {
        $token = $this->storeToken(
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS,
            'old-access',
            time() - OauthToken::ACCESS_TOKEN_LIFETIME - 60
        );
        $obtained = $this->authResponse('obtained-access', 'r1');
        $refreshed = $this->authResponse('refreshed-access', 'r2');
        $this->sender->queue[] = $obtained;
        $this->sender->queue[] = $refreshed;

        $this->assertSame(
            'obtained-access',
            $this->provider->obtainTokenRequest(OauthTokenInterface::SCOPE_CREATE_PAYMENT)
                ->getResponseEntity()->getAccessToken()
        );
        $this->assertSame(
            'refreshed-access',
            $this->provider->refreshTokenRequest($token)->getResponseEntity()->getAccessToken()
        );

        $this->assertSame(0, $this->tokens->writeCount);
        $this->assertSame('old-access', $token->getAccessToken());
        $this->assertSame(OauthTokenInterface::SCOPE_CREATE_PAYMENT, $this->authRequestEntity(0)->getScope());
        $this->assertSame('old-access-refresh', $this->authRequestEntity(1)->getRefreshToken());
    }

    /**
     * @param string      $apiMode
     * @param string|null $customUrl
     * @param string      $expected
     *
     * @dataProvider authUrlDataProvider
     */
    public function testAuthUrl($apiMode, $customUrl, $expected)
    {
        $this->configuration->setApiMode($apiMode);
        if ($apiMode === ClientConfigurationInterface::API_MODE_SANDBOX) {
            $this->configuration->setCustomSandboxUrl($customUrl);
            $this->configuration->setCustomLiveUrl('https://unused-live.test');
        } else {
            $this->configuration->setCustomLiveUrl($customUrl);
            $this->configuration->setCustomSandboxUrl('https://unused-sandbox.test');
        }
        $this->sender->queue[] = $this->authResponse('access', 'refresh');

        $this->provider->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame($expected, $this->sender->sent[0]->getUrl());
    }

    /**
     * @return array
     */
    public static function authUrlDataProvider()
    {
        return [
            'live default' => [
                ClientConfigurationInterface::API_MODE_LIVE,
                null,
                ApiClient::URL_LIVE . 'oauth/v2/token',
            ],
            'sandbox default' => [
                ClientConfigurationInterface::API_MODE_SANDBOX,
                null,
                ApiClient::URL_SANDBOX . 'oauth/v2/token',
            ],
            'custom live without slash' => [
                ClientConfigurationInterface::API_MODE_LIVE,
                'https://custom-live.test',
                'https://custom-live.test/oauth/v2/token',
            ],
            'custom sandbox with slash' => [
                ClientConfigurationInterface::API_MODE_SANDBOX,
                'https://custom-sandbox.test/',
                'https://custom-sandbox.test/oauth/v2/token',
            ],
        ];
    }

    public function testAuthUrlFollowsConfigurationChanges()
    {
        $this->sender->queue[] = $this->authResponse('access', 'refresh');
        $this->sender->queue[] = $this->authResponse('access', 'refresh');

        $this->provider->obtainTokenRequest(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
        $this->configuration->setApiMode(ClientConfigurationInterface::API_MODE_SANDBOX);
        $this->provider->obtainTokenRequest(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame(ApiClient::URL_LIVE . 'oauth/v2/token', $this->sender->sent[0]->getUrl());
        $this->assertSame(ApiClient::URL_SANDBOX . 'oauth/v2/token', $this->sender->sent[1]->getUrl());
    }

    private function createProvider(ClientConfigurationInterface $configuration): OauthTokenProvider
    {
        return new OauthTokenProvider(
            $configuration,
            new HttpClient($this->sender, new NullLogger()),
            $this->tokens
        );
    }

    private function key(string $scope): string
    {
        return md5($this->configuration->getHash() . $scope);
    }

    /**
     * @param string $scope
     *
     * @return array|null The saved parameters of the token for this scope (default credential set).
     */
    private function storedParams(string $scope): ?array
    {
        return $this->tokens->stored[$this->key($scope)] ?? null;
    }

    private function storeToken(string $scope, string $accessToken, int $updatedAt): OauthToken
    {
        $token = new OauthToken();
        $token->setAccessToken($accessToken)
            ->setRefreshToken($accessToken . '-refresh')
            ->setScope($scope)
            ->setUpdatedAt($updatedAt);
        $this->tokens->storeToken($this->key($scope), $token);

        return $token;
    }

    private function authResponse(
        string $accessToken,
        string $refreshToken,
        string $scope = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
    ): HttpResponse {
        return (new HttpResponse())->setStatusCode(200)->setBody(json_encode([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'expires_in' => 86400,
            'scope' => $scope,
            'token_type' => 'bearer',
        ]));
    }

    private function authRequestEntity(int $index): AuthenticationRequest
    {
        return new AuthenticationRequest($this->sender->sentForm($index));
    }
}
