<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Authorization
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Authorization;

use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\TokenStorageInterface;

/**
 * Keeps tokens in memory or in the given token storage, so clients sharing a storage see the same tokens.
 */
final class OauthTokenRegistry
{
    /** @var TokenStorageInterface|null */
    private $tokenStorage;

    /**
     * Tokens kept in memory when no token storage is given.
     *
     * @var OauthTokenInterface[]
     */
    private $tokens = [];

    /**
     * @param TokenStorageInterface|null $tokenStorage Where tokens are saved. If null, they are kept in memory only.
     */
    public function __construct(?TokenStorageInterface $tokenStorage = null)
    {
        $this->tokenStorage = $tokenStorage;
    }

    /**
     * Returns the stored token, or null if there is none or it has no access token.
     *
     * @param string $key
     *
     * @return OauthTokenInterface|null
     */
    public function get(string $key): ?OauthTokenInterface
    {
        $token = $this->tokens[$key] ?? null;

        if ($this->tokenStorage) {
            $tokenData = $this->tokenStorage->load();
            $token = $this->createToken($tokenData[$key] ?? null);
        }

        return $token && $token->getAccessToken() ? $token : null;
    }

    /**
     * Stores the token under the key, replacing any previous one.
     *
     * @param string              $key
     * @param OauthTokenInterface $token
     *
     * @return void
     */
    public function set(string $key, OauthTokenInterface $token): void
    {
        if (!$this->tokenStorage) {
            $this->tokens[$key] = $token;

            return;
        }

        $tokenData = $this->tokenStorage->load();
        $tokenData[$key] = $token->getParams();
        $this->tokenStorage->save($tokenData);
    }

    /**
     * Removes the token stored under the key, if any.
     *
     * @param string $key
     *
     * @return void
     */
    public function remove(string $key): void
    {
        if (!$this->tokenStorage) {
            unset($this->tokens[$key]);

            return;
        }

        $tokenData = $this->tokenStorage->load();

        if (array_key_exists($key, $tokenData)) {
            unset($tokenData[$key]);
            $this->tokenStorage->save($tokenData);
        }
    }

    /**
     * Builds a token from stored data. Invalid data counts as no token, so a new one is obtained.
     *
     * @param mixed $params
     *
     * @return OauthTokenInterface|null
     */
    private function createToken($params): ?OauthTokenInterface
    {
        if (!is_array($params) && !is_object($params)) {
            return null;
        }

        try {
            return (new OauthToken())->load($params);
        } catch (\TypeError | \UnexpectedValueException $exception) {
            return null;
        }
    }
}
