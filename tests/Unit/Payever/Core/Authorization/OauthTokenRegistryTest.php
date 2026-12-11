<?php

namespace Payever\Tests\Unit\Payever\Core\Authorization;

use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Authorization\OauthTokenRegistry;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\TokenStorageInterface;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Authorization\OauthTokenRegistry
 */
class OauthTokenRegistryTest extends TestCase
{
    /**
     * Storage stub with public $stored, $readCount and $writeCount.
     *
     * @var TokenStorageInterface
     */
    private $tokenStorage;

    /** @var OauthTokenRegistry */
    private $registry;

    protected function setUp(): void
    {
        $this->tokenStorage = new class implements TokenStorageInterface {
            /** @var array */
            public $stored = [];

            /** @var int */
            public $readCount = 0;

            /** @var int */
            public $writeCount = 0;

            public function load(): array
            {
                $this->readCount++;

                return $this->stored;
            }

            public function save(array $tokenData): void
            {
                $this->stored = $tokenData;
                $this->writeCount++;
            }
        };
        $this->registry = new OauthTokenRegistry($this->tokenStorage);
    }

    public function testMissingKeyReturnsNull()
    {
        $this->assertNull($this->registry->get('missing'));
        $this->assertSame(0, $this->tokenStorage->writeCount);
    }

    public function testLoadsStoredParamsIntoTokens()
    {
        $this->tokenStorage->stored = ['key' => $this->params('stored-access')];

        $token = $this->registry->get('key');

        $this->assertInstanceOf(OauthToken::class, $token);
        $this->assertSame('stored-access', $token->getAccessToken());
        $this->assertSame('stored-access-refresh', $token->getRefreshToken());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $token->getScope());
    }

    /**
     * Older plugin storages decoded JSON into objects. Such entries still load.
     */
    public function testLoadsObjectParams()
    {
        $this->tokenStorage->stored = ['key' => (object) $this->params('object-access')];

        $this->assertSame('object-access', $this->registry->get('key')->getAccessToken());
    }

    public function testSkipsInvalidEntries()
    {
        $this->tokenStorage->stored = ['broken' => 'not-a-token', 'empty' => null, 'key' => $this->params('access')];

        $this->assertNull($this->registry->get('broken'));
        $this->assertNull($this->registry->get('empty'));
        $this->assertSame('access', $this->registry->get('key')->getAccessToken());
    }

    /**
     * Stored values the typed token setters cannot accept are treated as no token instead of a TypeError.
     *
     * @dataProvider corruptParamsProvider
     */
    public function testCorruptEntryReturnsNull(array $corruptValues)
    {
        $this->tokenStorage->stored = [
            'corrupt' => array_merge($this->params('access'), $corruptValues),
            'key' => $this->params('other-access'),
        ];

        $this->assertNull($this->registry->get('corrupt'));
        $this->assertSame('other-access', $this->registry->get('key')->getAccessToken());
        $this->assertSame(0, $this->tokenStorage->writeCount);
    }

    public static function corruptParamsProvider(): array
    {
        return [
            'empty updated_at' => [['updated_at' => '']],
            'text updated_at' => [['updated_at' => 'abc']],
            'array updated_at' => [['updated_at' => [1]]],
            'text created_at' => [['created_at' => 'abc']],
            'array access_token' => [['access_token' => ['access']]],
            'array refresh_token' => [['refresh_token' => ['refresh']]],
            'array scope' => [['scope' => [OauthTokenInterface::SCOPE_PAYMENT_ACTIONS]]],
        ];
    }

    public function testCorruptObjectEntryReturnsNull()
    {
        $this->tokenStorage->stored = ['key' => (object) array_merge($this->params('access'), ['updated_at' => ''])];

        $this->assertNull($this->registry->get('key'));
    }

    /**
     * A token without an access token cannot authorize anything. It is treated as missing,
     * so a new one is obtained instead of sending an empty bearer token.
     */
    public function testSkipsTokensWithoutAccessToken()
    {
        $withoutAccessToken = $this->params('access');
        unset($withoutAccessToken['access_token']);
        $this->tokenStorage->stored = [
            'no-params' => [],
            'no-access' => $withoutAccessToken,
            'empty-access' => array_merge($this->params('access'), ['access_token' => '']),
        ];

        $this->assertNull($this->registry->get('no-params'));
        $this->assertNull($this->registry->get('no-access'));
        $this->assertNull($this->registry->get('empty-access'));

        $registry = new OauthTokenRegistry();
        $registry->set('key', new OauthToken());
        $this->assertNull($registry->get('key'));
    }

    /**
     * The registry does not cache the storage. Every read sees what is saved at that moment.
     */
    public function testLoadsTokenStorageOnEveryGet()
    {
        $this->tokenStorage->stored = ['key' => $this->params('access')];

        $this->assertSame('access', $this->registry->get('key')->getAccessToken());

        $this->tokenStorage->stored = ['key' => $this->params('changed-access')];

        $this->assertSame('changed-access', $this->registry->get('key')->getAccessToken());
        $this->assertNull($this->registry->get('missing'));
        $this->assertSame(3, $this->tokenStorage->readCount);
        $this->assertSame(0, $this->tokenStorage->writeCount);
    }

    public function testSetWritesAllTokensAsParams()
    {
        $this->tokenStorage->stored = ['other' => $this->params('other-access')];
        $token = $this->token('new-access');

        $this->registry->set('key', $token);

        $this->assertSame($token->getParams(), $this->registry->get('key')->getParams());
        $this->assertSame(1, $this->tokenStorage->writeCount);
        $this->assertSame(['other', 'key'], array_keys($this->tokenStorage->stored));
        $this->assertSame($token->getParams(), $this->tokenStorage->stored['key']);
        $this->assertSame('other-access', $this->tokenStorage->stored['other']['access_token']);
    }

    public function testSetReplacesExistingToken()
    {
        $this->tokenStorage->stored = ['key' => $this->params('old-access')];

        $this->registry->set('key', $this->token('new-access'));

        $this->assertSame('new-access', $this->registry->get('key')->getAccessToken());
        $this->assertSame('new-access', $this->tokenStorage->stored['key']['access_token']);
    }

    public function testRemoveDeletesOnlyThatKey()
    {
        $this->tokenStorage->stored = ['key' => $this->params('access'), 'other' => $this->params('other-access')];

        $this->registry->remove('key');

        $this->assertNull($this->registry->get('key'));
        $this->assertSame('other-access', $this->registry->get('other')->getAccessToken());
        $this->assertSame(['other'], array_keys($this->tokenStorage->stored));
        $this->assertSame(1, $this->tokenStorage->writeCount);
    }

    public function testRemoveMissingKeyDoesNotWrite()
    {
        $this->tokenStorage->stored = ['key' => $this->params('access')];

        $this->registry->remove('missing');

        $this->assertSame(0, $this->tokenStorage->writeCount);
        $this->assertSame(['key'], array_keys($this->tokenStorage->stored));
    }

    /**
     * Another registry instance (e.g. of another API client) saved a token after this one loaded.
     * A change made through this registry keeps that token.
     */
    public function testSetKeepsTokensSavedByAnotherInstance()
    {
        $this->registry->get('loaded');
        (new OauthTokenRegistry($this->tokenStorage))->set('other', $this->token('other-access'));

        $this->registry->set('key', $this->token('new-access'));

        $this->assertSame(['other', 'key'], array_keys($this->tokenStorage->stored));
    }

    public function testRemoveDeletesTokenSavedByAnotherInstance()
    {
        $this->registry->get('loaded');
        (new OauthTokenRegistry($this->tokenStorage))->set('other', $this->token('other-access'));
        (new OauthTokenRegistry($this->tokenStorage))->set('key', $this->token('access'));

        $this->registry->remove('key');

        $this->assertSame(['other'], array_keys($this->tokenStorage->stored));
    }

    public function testWithoutTokenStorageKeepsTokensInMemory()
    {
        $registry = new OauthTokenRegistry();
        $first = $this->token('first');
        $second = $this->token('second');

        $this->assertNull($registry->get('a'));

        $registry->set('a', $first);
        $registry->set('b', $second);
        $this->assertSame($first, $registry->get('a'));
        $this->assertSame($second, $registry->get('b'));

        $registry->remove('a');
        $this->assertNull($registry->get('a'));
        $this->assertSame($second, $registry->get('b'));
    }

    public function testInstancesWithoutTokenStorageDoNotShareTokens()
    {
        $registry = new OauthTokenRegistry();
        $registry->set('a', $this->token('first'));

        $this->assertNull((new OauthTokenRegistry())->get('a'));
    }

    public function testInstancesWithSameTokenStorageShareSavedTokens()
    {
        $this->registry->set('a', $this->token('first'));

        $this->assertSame('first', (new OauthTokenRegistry($this->tokenStorage))->get('a')->getAccessToken());
    }

    /**
     * This registry read a token, then another instance replaced and removed it. The next read sees each change.
     */
    public function testSeesChangesOfAnotherInstanceAfterRead()
    {
        $this->registry->set('a', $this->token('first'));
        $this->assertSame('first', $this->registry->get('a')->getAccessToken());
        $other = new OauthTokenRegistry($this->tokenStorage);

        $other->set('a', $this->token('second'));
        $this->assertSame('second', $this->registry->get('a')->getAccessToken());

        $other->remove('a');
        $this->assertNull($this->registry->get('a'));
    }

    private function params(string $accessToken): array
    {
        return $this->token($accessToken)->getParams();
    }

    private function token(string $accessToken): OauthToken
    {
        $token = new OauthToken();
        $token->setAccessToken($accessToken)
            ->setRefreshToken($accessToken . '-refresh')
            ->setScope(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)
            ->setUpdatedAt(time());

        return $token;
    }
}
