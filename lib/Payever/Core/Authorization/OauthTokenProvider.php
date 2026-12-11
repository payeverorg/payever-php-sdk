<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Authorization
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3/authentication
 */

namespace Payever\Sdk\Core\Authorization;

use InvalidArgumentException;
use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Base\TokenStorageInterface;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Http\Client\HttpClient;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\RequestEntity\AuthenticationRequest;
use Payever\Sdk\Core\Http\ResponseEntity\AuthenticationResponse;

/**
 * Provides OAuth tokens per credential set and scope, reusing, refreshing or obtaining them as needed.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class OauthTokenProvider
{
    public const SUB_URL_AUTH = 'oauth/v2/token';

    /** @var ClientConfigurationInterface */
    private $configuration;

    /** @var HttpClient Sends the token requests. */
    private $httpClient;

    /** @var OauthTokenRegistry */
    private $tokenRegistry;

    /**
     * @param ClientConfigurationInterface $configuration
     * @param HttpClient              $httpClient   Sends the token requests (Connection passes its own).
     * @param TokenStorageInterface|null   $tokenStorage Where tokens are saved. If null, they are kept in memory only.
     */
    public function __construct(
        ClientConfigurationInterface $configuration,
        HttpClient $httpClient,
        ?TokenStorageInterface $tokenStorage
    ) {
        $this->configuration = $configuration;
        $this->httpClient = $httpClient;
        $this->tokenRegistry = new OauthTokenRegistry($tokenStorage);
    }

    /**
     * Returns a valid token for the scope. Reuses the stored token, refreshes an expired one or obtains a new one.
     *
     * @param string $scope
     *
     * @return OauthTokenInterface
     *
     * @throws InvalidArgumentException If a new token is needed and the scope is not valid.
     * @throws \Exception If payever cannot be reached or rejects the credentials.
     * @throws ApiException If payever answers without an access token.
     */
    public function getToken(string $scope): OauthTokenInterface
    {
        $key = $this->key($scope);

        $token = $this->tokenRegistry->get($key);

        if (!$token || ($token->isExpired() && !$token->isRefreshable())) {
            $tokenData = $this->obtainTokenRequest($scope)->getResponseEntity()->toArray();
            $token = (new OauthToken())->load($tokenData)->setUpdatedAt();

            $this->tokenRegistry->set($key, $token);
        } elseif ($token->isExpired() && $token->isRefreshable()) {
            try {
                $tokenData = $this->refreshTokenRequest($token, $scope)->getResponseEntity()->toArray();
            } catch (ApiException $exception) {
                // payever rejected the refresh token (e.g. revoked or already used), so a new one is obtained.
                $tokenData = $this->obtainTokenRequest($scope)->getResponseEntity()->toArray();
            }

            $token->load($tokenData)->setUpdatedAt();

            $this->tokenRegistry->set($key, $token);
        }

        return $token;
    }

    /**
     * Removes the stored token of this scope, so the next getToken() obtains a new one.
     *
     * @param string $scope
     */
    public function invalidate(string $scope): void
    {
        $this->tokenRegistry->remove($this->key($scope));
    }

    /**
     * Requests a new token from payever. Does not store it; use getToken() for that.
     *
     * @link https://docs.payever.org/api/payments/v3/getting-started-v3/authentication Documentation
     *
     * @param string $scope
     *
     * @return ResponseInterface
     *
     * @throws InvalidArgumentException If the scope is not valid.
     * @throws \Exception
     */
    public function obtainTokenRequest(string $scope): ResponseInterface
    {
        $this->configuration->assertLoaded();

        if (!in_array($scope, OauthToken::getScopes(), true)) {
            throw new InvalidArgumentException('Scope provided is not valid');
        }

        $requestEntity = new AuthenticationRequest();
        $requestEntity
            ->setClientId($this->configuration->getClientId())
            ->setClientSecret($this->configuration->getClientSecret())
            ->setScope($scope)
            ->setGrantType(OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN);

        return $this->sendAuthenticationRequest($requestEntity);
    }

    /**
     * Requests updated token data with the token's refresh token. Does not store it; use getToken() for that.
     *
     * @param OauthTokenInterface $token
     * @param string|null         $scope The scope to refresh. If null, the token's own scope is used.
     *
     * @return ResponseInterface
     *
     * @throws \Exception
     */
    public function refreshTokenRequest(OauthTokenInterface $token, ?string $scope = null): ResponseInterface
    {
        $this->configuration->assertLoaded();

        $requestEntity = new AuthenticationRequest();
        $requestEntity
            ->setClientId($this->configuration->getClientId())
            ->setClientSecret($this->configuration->getClientSecret())
            ->setScope($scope ?? $token->getScope())
            ->setGrantType(OauthTokenInterface::GRAND_TYPE_REFRESH_TOKEN)
            ->setRefreshToken($token->getRefreshToken());

        return $this->sendAuthenticationRequest($requestEntity);
    }

    /**
     * @param AuthenticationRequest $requestEntity
     *
     * @return ResponseInterface
     *
     * @throws ApiException If payever answers without an access token.
     * @throws \Exception
     */
    private function sendAuthenticationRequest(AuthenticationRequest $requestEntity): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->getAuthenticationUrl())
            ->setRequestEntity($requestEntity)
            ->setResponseEntity(new AuthenticationResponse())
            ->build();

        $response = $this->httpClient->execute($request);

        /** @var AuthenticationResponse $responseEntity */
        $responseEntity = $response->getResponseEntity();
        if (!is_string($responseEntity->getAccessToken()) || $responseEntity->getAccessToken() === '') {
            throw new ApiException('payever returned no access token');
        }

        return $response;
    }

    /**
     * Returns the authentication URL: always the payever proxy or the configured custom URL.
     *
     * @return string
     */
    private function getAuthenticationUrl(): string
    {
        $baseUrl = $this->configuration->getCustomLiveUrl() ?: ApiClient::URL_LIVE;

        if ($this->configuration->getApiMode() === ClientConfigurationInterface::API_MODE_SANDBOX) {
            $baseUrl = $this->configuration->getCustomSandboxUrl() ?: ApiClient::URL_SANDBOX;
        }

        return rtrim($baseUrl, '/') . '/' . self::SUB_URL_AUTH;
    }

    /**
     * @param string $scope
     *
     * @return string
     */
    private function key(string $scope): string
    {
        return md5($this->configuration->getHash() . $scope);
    }
}
