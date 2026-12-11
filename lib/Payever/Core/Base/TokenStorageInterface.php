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
 * Loads and saves the OAuth token data as a plain array (e.g. in a WordPress option or a DB row).
 * load() runs on every token read, so it must be cheap and must not cache the data.
 *
 * @see \Payever\Sdk\Core\Authorization\OauthTokenRegistry
 */
interface TokenStorageInterface
{
    /**
     * Loads the previously saved token data. Returns an empty array if nothing was saved.
     *
     * @return array Token params by key.
     */
    public function load(): array;

    /**
     * Saves the token data, replacing the previously saved data.
     *
     * @param array $tokenData Token params by key.
     *
     * @return void
     */
    public function save(array $tokenData): void;
}
