<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Core
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core;

use Payever\Sdk\Core\Base\ApiClientInterface;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Helper\UrlHelper;

/**
 * Base class of the payever API clients. Endpoints build the requests and send them through the connection
 * with the token scope they need (none for public endpoints).
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
abstract class ApiClient implements ApiClientInterface
{
    /**
     * Default API hosts (the payever proxy).
     */
    public const URL_SANDBOX = 'https://proxy.staging.devpayever.com/';
    public const URL_LIVE    = 'https://proxy.payever.org/';

    /** @var ConnectionInterface */
    private $connection;

    /**
     * @param ConnectionInterface $connection Can be shared by several API clients.
     */
    public function __construct(ConnectionInterface $connection)
    {
        $this->connection = $connection;
    }

    /**
     * {@inheritdoc}
     */
    public function getConnection(): ConnectionInterface
    {
        return $this->connection;
    }

    /**
     * {@inheritdoc}
     */
    public function getConfiguration(): ClientConfigurationInterface
    {
        return $this->connection->getConfiguration();
    }

    /**
     * {@inheritdoc}
     */
    public function getToken(string $scope = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS): OauthTokenInterface
    {
        return $this->connection->getToken($scope);
    }

    /**
     * Returns a copy of this client that logs failed requests at the given level. Tokens stay shared.
     *
     * @param string $logLevel One of the {@see \Psr\Log\LogLevel} constants.
     *
     * @return static
     */
    public function withFailureLogLevel(string $logLevel): self
    {
        $connection = clone $this->connection;
        $connection->setFailureLogLevel($logLevel);

        $client = clone $this;
        $client->connection = $connection;

        return $client;
    }

    /**
     * @see ConnectionInterface::send()
     *
     * @param RequestInterface $request
     * @param string|null      $scope Token scope, {@see OauthTokenInterface}. Null for public endpoints.
     *
     * @return ResponseInterface
     *
     * @throws \Exception
     */
    final protected function send(RequestInterface $request, ?string $scope = null): ResponseInterface
    {
        return $this->connection->send($request, $scope);
    }

    /**
     * @see ConnectionInterface::fetch()
     *
     * @param RequestInterface $request
     * @param string|null      $scope Token scope, {@see OauthTokenInterface}. Null for public endpoints.
     *
     * @return string
     *
     * @throws \Exception
     */
    final protected function fetch(RequestInterface $request, ?string $scope = null): string
    {
        return $this->connection->fetch($request, $scope);
    }

    /**
     * @see ConnectionInterface::download()
     *
     * @param string $fileUrl
     * @param string $savePath
     *
     * @return void
     *
     * @throws \Exception
     */
    final protected function download(string $fileUrl, string $savePath): void
    {
        $this->connection->download($fileUrl, $savePath);
    }

    /**
     * Returns the API URL for a sub-URL template, with URL-encoded values.
     *
     * @see UrlHelper::buildPath()
     *
     * @param string $template  Sub-URL template with {name} placeholders, e.g. 'api/payment/{paymentId}'.
     * @param mixed  ...$values Values for the placeholders, in placeholder order.
     *
     * @return string
     *
     * @throws \InvalidArgumentException If the values do not match the placeholders or a value is invalid.
     */
    final protected function url(string $template, ...$values): string
    {
        $configuration = $this->getConfiguration();
        $baseUrl = $configuration->getCustomLiveUrl() ?: static::URL_LIVE;

        if ($configuration->getApiMode() === ClientConfigurationInterface::API_MODE_SANDBOX) {
            $baseUrl = $configuration->getCustomSandboxUrl() ?: static::URL_SANDBOX;
        }

        return rtrim($baseUrl, '/') . '/' . UrlHelper::buildPath($template, ...$values);
    }
}
