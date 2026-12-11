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

/**
 * Interface describes functions required to be implemented in v1 of payever OauthToken
 */
interface OauthTokenInterface
{
    public const SCOPE_CREATE_PAYMENT  = 'API_CREATE_PAYMENT';

    public const SCOPE_PAYMENT_INFO    = 'API_PAYMENT_INFO';

    public const SCOPE_PAYMENT_ACTIONS = 'API_PAYMENT_ACTIONS';

    public const GRAND_TYPE_OBTAIN_TOKEN  = 'http://www.payever.de/api/payment';

    public const GRAND_TYPE_REFRESH_TOKEN = 'refresh_token';

    /**
     * Returns access token
     *
     * @return string|null
     */
    public function getAccessToken(): ?string;

    /**
     * Returns refresh token
     *
     * @return string|null
     */
    public function getRefreshToken(): ?string;

    /**
     * Returns time in seconds till expiration
     *
     * @return int
     */
    public function getExpiresIn(): int;

    /**
     * Returns the scope of the token
     *
     * @return string|null
     */
    public function getScope(): ?string;

    /**
     * Returns available scopes
     *
     * @return array
     */
    public static function getScopes(): array;

    /**
     * Returns available Grand Types
     *
     * @return array
     */
    public static function getGrandTypes(): array;

    /**
     * Returns when the token was obtained
     *
     * @return int UNIX timestamp
     */
    public function getCreatedAt(): int;

    /**
     * Returns when the token was updated
     *
     * @return int|null UNIX timestamp.
     */
    public function getUpdatedAt(): ?int;

    /**
     * Sets token update time
     *
     * @param int|null $updatedAt
     *
     * @return $this
     */
    public function setUpdatedAt(?int $updatedAt = null): OauthTokenInterface;

    /**
     * Returns params hashsum
     *
     * @return string
     */
    public function getHash(): string;

    /**
     * Returns array with OauthToken Params
     *
     * @return array
     */
    public function getParams(): array;

    /**
     * Checks if access token has expired
     *
     * @return bool
     */
    public function isExpired(): bool;

    /**
     * Checks if refresh token is still valid
     *
     * @return bool
     */
    public function isRefreshable(): bool;

    /**
     * Loads OauthToken data
     *
     * @param string|array $params
     *
     * @return $this
     */
    public function load($params): OauthTokenInterface;
}
