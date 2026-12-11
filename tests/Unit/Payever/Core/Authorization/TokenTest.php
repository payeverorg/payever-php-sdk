<?php

namespace Payever\Sdk\Core\Authorization {

    use Payever\Tests\Unit\Payever\Core\Authorization\TokenTest;

    /**
     * Test clock for OauthToken: unqualified time() calls in this namespace resolve here first.
     * Falls back to the real clock unless TokenTest has frozen it.
     *
     * @return int
     */
    function time(): int
    {
        return TokenTest::$now ?? \time();
    }
}

namespace Payever\Tests\Unit\Payever\Core\Authorization {

    use Payever\Sdk\Core\Authorization\OauthToken;
    use PHPUnit\Framework\TestCase;

    /**
     * Class TokenTest
     *
     * @see \Payever\Sdk\Core\Authorization\OauthToken
     */
    class TokenTest extends TestCase
    {
        private const NOW = 1700000000;

        /** @var int|null Frozen time for OauthToken; null means the real clock */
        public static $now;

        protected function setUp(): void
        {
            self::$now = self::NOW;
        }

        protected function tearDown(): void
        {
            self::$now = null;
        }

        private function getTokenFields()
        {
            return array(
                'scope'         => OauthToken::SCOPE_CREATE_PAYMENT,
                'access_token'  => 'stub_access_token',
                'refresh_token' => 'stub_refresh_token',
                'created_at'    => self::NOW,
                'updated_at'    => self::NOW,
            );
        }

        /**
         * @throws \Exception
         */
        public function testLoadOnConstruct()
        {
            $fields = $this->getTokenFields();
            $token = new OauthToken($fields);

            $this->assertEquals($fields, $token->getParams());
        }

        /**
         * @throws \Exception
         */
        public function testLoadFields()
        {
            $fields = $this->getTokenFields();
            $token = new OauthToken();

            $this->assertNotEmpty($token->getCreatedAt());
            $this->assertEmpty($token->getUpdatedAt());
            $this->assertEmpty($token->getAccessToken());
            $this->assertEmpty($token->getRefreshToken());
            $this->assertEmpty($token->getScope());

            $token->load($fields);

            $this->assertEquals($fields, $token->getParams());

            $this->assertEquals($fields['scope'], $token->getScope());
            $this->assertEquals($fields['access_token'], $token->getAccessToken());
            $this->assertEquals($fields['refresh_token'], $token->getRefreshToken());
            $this->assertEquals($fields['created_at'], $token->getCreatedAt());
            $this->assertEquals($fields['updated_at'], $token->getUpdatedAt());
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::load()
         */
        public function testLoadFailedBadJson()
        {
            $this->expectException(\UnexpectedValueException::class);
            $this->expectExceptionCode(JSON_ERROR_SYNTAX);
            $token = new OauthToken();

            $token->load("[\"\"access_token\": \"stub\"]");
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::getHash()
         *
         * @throws \Exception
         */
        public function testGetHash()
        {
            $fields = $this->getTokenFields();
            $token = new OauthToken($fields);

            $expectedHash = md5(json_encode($fields));

            $this->assertEquals($expectedHash, $token->getHash());
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::isExpired()
         * @see \Payever\Sdk\Core\Authorization\OauthToken::getExpiresIn()
         *
         * @throws \Exception
         */
        public function testIsExpired()
        {
            $token = new OauthToken();

            $this->assertSame(self::NOW, $token->getCreatedAt(), 'created_at defaults to the current time');
            $this->assertSame(0, $token->getExpiresIn());
            $this->assertFalse($token->isExpired());

            $token->load($this->getTokenFields());

            $this->assertSame(OauthToken::ACCESS_TOKEN_LIFETIME, $token->getExpiresIn());
            $this->assertFalse($token->isExpired());

            // One second before the lifetime ends the token is still valid.
            self::$now = self::NOW + OauthToken::ACCESS_TOKEN_LIFETIME - 1;

            $this->assertSame(1, $token->getExpiresIn());
            $this->assertFalse($token->isExpired());

            // Exactly at the end of the lifetime it is expired.
            self::$now = self::NOW + OauthToken::ACCESS_TOKEN_LIFETIME;

            $this->assertSame(0, $token->getExpiresIn());
            $this->assertTrue($token->isExpired());

            // Later it stays expired; expires_in never goes negative.
            self::$now = self::NOW + OauthToken::ACCESS_TOKEN_LIFETIME + 100;

            $this->assertSame(0, $token->getExpiresIn());
            $this->assertTrue($token->isExpired());

            $token->setAccessToken(null);

            $this->assertFalse($token->isExpired(), 'a token without an access token is never reported as expired');
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::setUpdatedAt()
         */
        public function testSetUpdatedAtWithoutValueUsesCurrentTime()
        {
            $token = new OauthToken($this->getTokenFields());
            self::$now = self::NOW + 50;

            $token->setUpdatedAt();

            $this->assertSame(self::NOW + 50, $token->getUpdatedAt());
            $this->assertSame(OauthToken::ACCESS_TOKEN_LIFETIME, $token->getExpiresIn());
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::isRefreshable()
         *
         * @throws \Exception
         */
        public function testIsRefreshable()
        {
            $token = new OauthToken();

            $this->assertFalse($token->isRefreshable());

            $token->load($this->getTokenFields());

            $this->assertTrue($token->isRefreshable());

            self::$now = self::NOW + OauthToken::REFRESH_TOKEN_LIFETIME - 1;

            $this->assertTrue($token->isRefreshable());

            self::$now = self::NOW + OauthToken::REFRESH_TOKEN_LIFETIME;

            $this->assertFalse($token->isRefreshable());

            self::$now = self::NOW;
            $token->setRefreshToken(null);

            $this->assertFalse($token->isRefreshable(), 'a token without a refresh token is not refreshable');

            $token->setRefreshToken('');

            $this->assertFalse($token->isRefreshable());
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::getScopes()
         */
        public function testGetScopes()
        {
            $scopes = array(
                'API_PAYMENT_ACTIONS',
                'API_CREATE_PAYMENT',
                'API_PAYMENT_INFO',
            );

            $this->assertEquals($scopes, OauthToken::getScopes());
        }

        /**
         * @see \Payever\Sdk\Core\Authorization\OauthToken::getGrandTypes()
         */
        public function testGrantTypes()
        {
            $this->assertEquals(
                array('refresh_token', 'http://www.payever.de/api/payment'),
                OauthToken::getGrandTypes()
            );
        }
    }
}
