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
 * Interface shared by every payever API client.
 * Methods that need a token throw ConfigurationException if client ID, secret or business UUID is not set.
 */
interface ApiClientInterface
{
    /**
     * Returns the connection that authorizes, sends and logs the requests. It can be shared by several clients.
     *
     * @return ConnectionInterface
     */
    public function getConnection(): ConnectionInterface;

    /**
     * Returns the configuration the client was created with.
     *
     * @return ClientConfigurationInterface
     */
    public function getConfiguration(): ClientConfigurationInterface;

    /**
     * Returns the OAuth token used for further requests.
     *
     * @link https://docs.payever.org/api/payments/v3/getting-started-v3/authentication Documentation
     *
     * @param string $scope Scope in which the token will be used, {@see OauthTokenInterface}.
     *
     * @return OauthTokenInterface
     *
     * @throws ConfigurationException If a new token is needed and client ID, client secret or business UUID is not set.
     * @throws \InvalidArgumentException If a new token is needed and $scope is not valid.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function getToken(string $scope = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS): OauthTokenInterface;
}
