<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\TokenStorageInterface;

/**
 * Token storage for unit tests. Keeps the saved token data in public $stored and counts writes.
 */
class RecordingTokenStorage implements TokenStorageInterface
{
    /**
     * Token parameters by key, as last saved.
     *
     * @var array
     */
    public $stored = [];

    /** @var int */
    public $writeCount = 0;

    public function load(): array
    {
        return $this->stored;
    }

    public function save(array $tokenData): void
    {
        $this->stored = $tokenData;
        $this->writeCount++;
    }

    /**
     * Stores a token as if it had been saved before. This is not counted as a write.
     *
     * @param string              $key
     * @param OauthTokenInterface $token
     */
    public function storeToken(string $key, OauthTokenInterface $token): void
    {
        $this->stored[$key] = $token->getParams();
    }

    /**
     * Returns the saved token, or null.
     *
     * @param string $key
     *
     * @return OauthToken|null
     */
    public function storedToken(string $key): ?OauthToken
    {
        return isset($this->stored[$key]) ? (new OauthToken())->load($this->stored[$key]) : null;
    }
}
