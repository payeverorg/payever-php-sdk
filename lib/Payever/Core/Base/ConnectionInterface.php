<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\TransportException;

/**
 * Connection to the payever API, shared by the API clients. Authorizes, sends and logs the requests.
 * Implementations must be safe to clone. A clone shares the tokens and has its own failure log level,
 * {@see \Payever\Sdk\Core\ApiClient::withFailureLogLevel()}.
 */
interface ConnectionInterface
{
    /**
     * @return ClientConfigurationInterface
     */
    public function getConfiguration(): ClientConfigurationInterface;

    /**
     * Returns a valid token for the scope. Reuses the stored token, refreshes an expired one or obtains a new one.
     *
     * @param string $scope Token scope, {@see OauthTokenInterface}.
     *
     * @return OauthTokenInterface
     *
     * @throws ConfigurationException If a new token is needed and client ID, client secret or business UUID is not set.
     * @throws \Exception
     */
    public function getToken(string $scope): OauthTokenInterface;

    /**
     * Sends the request. With a scope, the request is authorized with a token of that scope
     * and retried once with a new token if the API answers 403.
     *
     * @param RequestInterface $request
     * @param string|null      $scope Token scope, {@see OauthTokenInterface}. Null for public endpoints.
     *
     * @return ResponseInterface
     *
     * @throws ConfigurationException If $scope is given and client ID, client secret or business UUID is not set.
     * @throws ApiException If the API answers with an HTTP error status, an error in the body or no valid JSON.
     * @throws TransportException If no HTTP response was received.
     * @throws \Exception
     */
    public function send(RequestInterface $request, ?string $scope = null): ResponseInterface;

    /**
     * Sends the request like send(), but returns the raw response body.
     *
     * @param RequestInterface $request
     * @param string|null      $scope
     *
     * @return string
     *
     * @throws ConfigurationException If $scope is given and client ID, client secret or business UUID is not set.
     * @throws \Exception
     */
    public function fetch(RequestInterface $request, ?string $scope = null): string;

    /**
     * Downloads a file to the given path without a token. A failed download leaves no partial file.
     *
     * @param string $fileUrl
     * @param string $savePath
     *
     * @return void
     *
     * @throws \Exception
     */
    public function download(string $fileUrl, string $savePath): void;

    /**
     * Sets the log level for failed calls. CRITICAL by default.
     *
     * @param string $logLevel One of the {@see \Psr\Log\LogLevel} constants.
     *
     * @return void
     */
    public function setFailureLogLevel(string $logLevel): void;
}
