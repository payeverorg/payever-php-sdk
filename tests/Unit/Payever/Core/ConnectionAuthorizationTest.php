<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\ResponseEntity\DynamicResponse;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingTokenStorage;
use PHPUnit\Framework\TestCase;

/**
 * Covers how Connection::send() and fetch() add the Authorization header of a scope, send public requests
 * without it, and retry once with a new token after a 403. No network access.
 *
 * @see \Payever\Sdk\Core\Connection
 *
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class ConnectionAuthorizationTest extends TestCase
{
    private const SCOPE = OauthTokenInterface::SCOPE_PAYMENT_INFO;
    private const OTHER_SCOPE = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS;

    /** @var ClientConfiguration */
    private $configuration;

    /** @var RecordingTokenStorage */
    private $tokens;

    /** @var QueueTransport */
    private $sender;

    /** @var Connection */
    private $connection;

    protected function setUp(): void
    {
        $this->configuration = new ClientConfiguration('test-client-id', 'test-client-secret', 'test-business-uuid');
        $this->tokens = new RecordingTokenStorage();
        $this->sender = new QueueTransport();
        $this->connection = $this->createConnection($this->configuration);
    }

    public function testSendAddsAuthorizationHeaderOfTheScope()
    {
        $this->storeToken(self::SCOPE, 'info-access');
        $this->storeToken(self::OTHER_SCOPE, 'actions-access');
        $request = $this->request();
        $this->sender->respond(200, '{"result":"ok"}');

        $response = $this->connection->send($request, self::SCOPE);

        $this->assertSame('ok', $response->getResponseEntity()->getResult());
        $this->assertCount(1, $this->sender->sent);
        $this->assertSame('Bearer info-access', $this->sender->sent[0]->getHeaders()['Authorization']);
        $this->assertSame(['Authorization: Bearer info-access'], $this->authorizationLines($request));
    }

    public function testSendReplacesAuthorizationHeaderSetBefore()
    {
        $this->storeToken(self::SCOPE, 'current-access');
        $request = RequestBuilder::get('https://api.example.test/resource')
            ->addHeader('Authorization', 'Bearer old-access')
            ->build();
        $this->sender->respond();

        $this->connection->send($request, self::SCOPE);

        $this->assertSame(['Authorization: Bearer current-access'], $this->authorizationLines($request));
    }

    /**
     * Header names are case-insensitive, so an Authorization header set by the caller in any case is replaced.
     * Each entry of the sent headers becomes one header line in CurlClient.
     *
     * @dataProvider callerAuthorizationHeadersProvider
     */
    public function testScopedRequestSendsExactlyOneAuthorizationHeader(array $callerHeaders)
    {
        $this->storeToken(self::SCOPE, 'info-access');
        $request = $this->requestWithHeaders($callerHeaders);
        $this->sender->respond();

        $this->connection->send($request, self::SCOPE);

        $this->assertCount(1, $this->sender->sent);
        $sentHeaders = $this->sender->sent[0]->getHeaders();
        $this->assertSame(['Authorization: Bearer info-access'], $this->authorizationLinesIn($sentHeaders));
        $this->assertSame('kept', $sentHeaders['X-Custom']);
    }

    /**
     * @dataProvider callerAuthorizationHeadersProvider
     */
    public function testScopedFetchSendsExactlyOneAuthorizationHeader(array $callerHeaders)
    {
        $this->storeToken(self::SCOPE, 'info-access');
        $this->sender->respond(200, 'raw-content');

        $this->connection->fetch($this->requestWithHeaders($callerHeaders), self::SCOPE);

        $this->assertSame(
            ['Authorization: Bearer info-access'],
            $this->authorizationLinesIn($this->sender->sent[0]->getHeaders())
        );
    }

    /**
     * @dataProvider callerAuthorizationHeadersProvider
     */
    public function testRetryAfter403SendsExactlyOneAuthorizationHeader(array $callerHeaders)
    {
        $this->storeToken(self::SCOPE, 'stale-access');
        $this->sender->respondError(403, 'Forbidden')
            ->respondToken('fresh-access', self::SCOPE)
            ->respond();

        $this->connection->send($this->requestWithHeaders($callerHeaders), self::SCOPE);

        $this->assertCount(3, $this->sender->sent);
        $this->assertSame(
            ['Authorization: Bearer stale-access'],
            $this->authorizationLinesIn($this->sender->sent[0]->getHeaders())
        );
        $this->assertSame(
            ['Authorization: Bearer fresh-access'],
            $this->authorizationLinesIn($this->sender->sent[2]->getHeaders())
        );
    }

    /**
     * @return array
     */
    public static function callerAuthorizationHeadersProvider(): array
    {
        return [
            'lowercase' => [['authorization' => 'Bearer caller-lower']],
            'canonical' => [['Authorization' => 'Bearer caller-canonical']],
            'both' => [['authorization' => 'Bearer caller-lower', 'Authorization' => 'Bearer caller-canonical']],
            'uppercase' => [['AUTHORIZATION' => 'Basic dXNlcjpwYXNz']],
        ];
    }

    /**
     * Without a scope the SDK adds no token, so the caller's last Authorization header is sent.
     */
    public function testUnscopedRequestKeepsCallerAuthorizationHeader()
    {
        $connection = $this->createConnection(new ClientConfiguration());
        $callerHeaders = ['authorization' => 'Bearer caller-lower', 'Authorization' => 'Bearer caller-canonical'];
        $this->sender->respond();

        $connection->send($this->requestWithHeaders($callerHeaders));

        $this->assertSame(
            ['Authorization: Bearer caller-canonical'],
            $this->authorizationLinesIn($this->sender->sent[0]->getHeaders())
        );
    }

    public function testSendObtainsTokenWhenNoneStored()
    {
        $request = $this->request();
        $this->sender->respondToken('new-access', self::SCOPE)->respond();

        $this->connection->send($request, self::SCOPE);

        $this->assertCount(2, $this->sender->sent);
        $this->assertSame(self::SCOPE, $this->sender->sentForm(0)['scope']);
        $this->assertSame('https://api.example.test/resource', $this->sender->sent[1]->getUrl());
        $this->assertSame('Bearer new-access', $request->getHeaders()['Authorization']);
    }

    /**
     * Corrupt stored token data does not break the call. A new token is obtained and saved over it.
     */
    public function testSendObtainsTokenWhenStoredTokenIsCorrupt()
    {
        $this->storeToken(self::SCOPE, 'stored-access');
        $this->tokens->stored[$this->key(self::SCOPE)]['updated_at'] = '';
        $request = $this->request();
        $this->sender->respondToken('new-access', self::SCOPE)->respond();

        $this->connection->send($request, self::SCOPE);

        $this->assertCount(2, $this->sender->sent);
        $this->assertSame(self::SCOPE, $this->sender->sentForm(0)['scope']);
        $this->assertSame('Bearer new-access', $request->getHeaders()['Authorization']);
        $this->assertSame('new-access', $this->tokens->storedToken($this->key(self::SCOPE))->getAccessToken());
    }

    public function testSendWithoutScopeSendsRequestAsItIs()
    {
        // Credentials are not needed for public endpoints.
        $connection = $this->createConnection(new ClientConfiguration());
        $request = $this->request();
        $this->sender->respond();

        $connection->send($request);

        $this->assertCount(1, $this->sender->sent);
        $this->assertArrayNotHasKey('Authorization', $this->sender->sent[0]->getHeaders());
        $this->assertSame([], $this->authorizationLines($request));
        $this->assertSame(0, $this->tokens->writeCount);
    }

    public function testSendWithScopeRejectsMissingCredentialsBeforeAnyRequest()
    {
        $configuration = new ClientConfiguration();
        $connection = $this->createConnection($configuration);
        // A token exists, so only the missing-credentials check can stop the request.
        $this->storeToken(self::SCOPE, 'info-access', $configuration);

        try {
            $connection->send($this->request(), self::SCOPE);
            $this->fail('ConfigurationException expected');
        } catch (ConfigurationException $exception) {
            $this->assertSame([], $this->sender->sent);
        }
    }

    public function testSendRetriesOnceWithNewTokenOfTheSameScopeAfter403()
    {
        $this->storeToken(self::SCOPE, 'stale-access');
        $otherScopeToken = $this->storeToken(self::OTHER_SCOPE, 'actions-access');
        $request = $this->request();
        $this->sender->respondError(403, 'Forbidden')
            ->respondToken('fresh-access', self::SCOPE)
            ->respond(200, '{"result":"ok"}');

        $response = $this->connection->send($request, self::SCOPE);

        $this->assertSame('ok', $response->getResponseEntity()->getResult());
        $this->assertCount(3, $this->sender->sent);
        $this->assertSame('Bearer stale-access', $this->sender->sent[0]->getHeaders()['Authorization']);
        $this->assertSame(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN, $this->sender->sentForm(1)['grant_type']);
        $this->assertSame(self::SCOPE, $this->sender->sentForm(1)['scope']);
        $this->assertSame('Bearer fresh-access', $this->sender->sent[2]->getHeaders()['Authorization']);
        $this->assertSame(['Authorization: Bearer fresh-access'], $this->authorizationLines($request));

        // Only the token of the failed scope is replaced.
        $this->assertSame('fresh-access', $this->tokens->storedToken($this->key(self::SCOPE))->getAccessToken());
        $this->assertSame($otherScopeToken->getParams(), $this->tokens->stored[$this->key(self::OTHER_SCOPE)]);
    }

    public function testSendThrowsSecond403()
    {
        $this->storeToken(self::SCOPE, 'stale-access');
        $this->sender->respondError(403, 'Forbidden')
            ->respondToken('fresh-access', self::SCOPE)
            ->respondError(403, 'Forbidden again');

        try {
            $this->connection->send($this->request(), self::SCOPE);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame(403, $exception->getCode());
            $this->assertSame('Forbidden again', $exception->getMessage());
        }
        $this->assertCount(3, $this->sender->sent);
    }

    /**
     * @dataProvider notRetriedErrorProvider
     */
    public function testSendDoesNotRetryOtherErrors(callable $answer, int $expectedCode)
    {
        $stored = $this->storeToken(self::SCOPE, 'access');
        $answer($this->sender);

        $this->assertThrowsCode($expectedCode, function () {
            $this->connection->send($this->request(), self::SCOPE);
        });

        $this->assertCount(1, $this->sender->sent);
        $this->assertSame($stored->getParams(), $this->tokens->stored[$this->key(self::SCOPE)]);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    /**
     * @return array
     */
    public static function notRetriedErrorProvider(): array
    {
        return [
            'server error' => [
                static function (QueueTransport $sender) {
                    $sender->respondError(500, 'Server error');
                },
                500,
            ],
            'not found' => [
                static function (QueueTransport $sender) {
                    $sender->respondError(404, 'Not found');
                },
                404,
            ],
            'unauthorized' => [
                static function (QueueTransport $sender) {
                    $sender->respond(401, '{"error":"unauthorized"}');
                },
                401,
            ],
            // A cURL error number is not an HTTP status, even when it equals 403.
            'transport error 403' => [
                static function (QueueTransport $sender) {
                    $sender->throwException(TransportException::fromCurlError(403, 'cURL error'));
                },
                403,
            ],
            // Only an API response counts, not a transport error that saw a 403 status.
            'transport error with HTTP status 403' => [
                static function (QueueTransport $sender) {
                    $sender->throwException(
                        TransportException::fromCurlError(CURLE_RECV_ERROR, 'Connection reset', 403)
                    );
                },
                CURLE_RECV_ERROR,
            ],
        ];
    }

    public function testSendWithoutScopeIsNotRetriedAfter403()
    {
        $this->sender->respondError(403, 'Forbidden');
        $request = $this->request();

        $this->assertThrowsCode(403, function () use ($request) {
            $this->connection->send($request);
        });

        $this->assertCount(1, $this->sender->sent);
        $this->assertSame([], $this->authorizationLines($request));
    }

    public function testFetchAddsAuthorizationHeaderOfTheScope()
    {
        $this->storeToken(self::SCOPE, 'info-access');
        $request = $this->request();
        $this->sender->respond(200, 'raw-content');

        $this->assertSame('raw-content', $this->connection->fetch($request, self::SCOPE));

        $this->assertSame('Bearer info-access', $this->sender->sent[0]->getHeaders()['Authorization']);
    }

    public function testFetchWithoutScopeSendsRequestAsItIs()
    {
        $connection = $this->createConnection(new ClientConfiguration());
        $request = $this->request();
        $this->sender->respond(200, 'raw-content');

        $this->assertSame('raw-content', $connection->fetch($request));
        $this->assertSame([], $this->authorizationLines($request));
    }

    public function testFetchRetriesOnceWithNewTokenOfTheSameScopeAfter403()
    {
        $this->storeToken(self::SCOPE, 'stale-access');
        $otherScopeToken = $this->storeToken(self::OTHER_SCOPE, 'actions-access');
        $request = $this->request();
        $this->sender->respondError(403, 'Forbidden')
            ->respondToken('fresh-access', self::SCOPE)
            ->respond(200, 'raw-content');

        $this->assertSame('raw-content', $this->connection->fetch($request, self::SCOPE));

        $this->assertCount(3, $this->sender->sent);
        $this->assertSame(self::SCOPE, $this->sender->sentForm(1)['scope']);
        $this->assertSame(['Authorization: Bearer fresh-access'], $this->authorizationLines($request));
        $this->assertSame($otherScopeToken->getParams(), $this->tokens->stored[$this->key(self::OTHER_SCOPE)]);
    }

    /**
     * @dataProvider notRetriedErrorProvider
     */
    public function testFetchDoesNotRetryOtherErrors(callable $answer, int $expectedCode)
    {
        $this->storeToken(self::SCOPE, 'access');
        $answer($this->sender);

        $this->assertThrowsCode($expectedCode, function () {
            $this->connection->fetch($this->request(), self::SCOPE);
        });

        $this->assertCount(1, $this->sender->sent);
        $this->assertSame(0, $this->tokens->writeCount);
    }

    private function createConnection(ClientConfiguration $configuration): Connection
    {
        return new Connection($configuration, $this->tokens, null, $this->sender);
    }

    private function request(): Request
    {
        return RequestBuilder::get('https://api.example.test/resource')
            ->setResponseEntity(new DynamicResponse())
            ->build();
    }

    /**
     * Returns a request with the caller's headers next to an unrelated custom header.
     */
    private function requestWithHeaders(array $headers): Request
    {
        $builder = RequestBuilder::get('https://api.example.test/resource')
            ->setResponseEntity(new DynamicResponse())
            ->addHeader('X-Custom', 'kept');
        foreach ($headers as $name => $value) {
            $builder->addHeader($name, $value);
        }

        return $builder->build();
    }

    /**
     * Returns the Authorization header lines of the SDK request.
     */
    private function authorizationLines(Request $request): array
    {
        return $this->authorizationLinesIn($request->getHeaders());
    }

    /**
     * Returns the Authorization header lines of the headers, whatever the case of their names.
     */
    private function authorizationLinesIn(array $headers): array
    {
        $lines = [];
        foreach ($headers as $name => $value) {
            if (strcasecmp($name, 'Authorization') === 0) {
                $lines[] = $name . ': ' . $value;
            }
        }

        return $lines;
    }

    private function key(string $scope): string
    {
        return md5($this->configuration->getHash() . $scope);
    }

    private function storeToken(
        string $scope,
        string $accessToken,
        ?ClientConfiguration $configuration = null
    ): OauthToken {
        $token = new OauthToken();
        $token->setAccessToken($accessToken)
            ->setRefreshToken($accessToken . '-refresh')
            ->setScope($scope)
            ->setUpdatedAt(time() - 60);
        $this->tokens->storeToken(md5(($configuration ?: $this->configuration)->getHash() . $scope), $token);

        return $token;
    }

    private function assertThrowsCode(int $expectedCode, callable $call): void
    {
        try {
            $call();
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame($expectedCode, $exception->getCode());
        }
    }
}
