<?php

namespace Payever\Tests\Unit\Payever\Core\Helper;

use Payever\Sdk\Core\Helper\LogHelper;
use PHPUnit\Framework\TestCase;

class LogHelperTest extends TestCase
{
    public function testMaskMasksSensitiveKeysRecursively()
    {
        $data = [
            'client_id' => 'client-id',
            'client_secret' => 'secret-value',
            'grant_type' => 'refresh_token',
            'token_type' => 'bearer',
            'Refresh_Token' => 'refresh-value',
            'nested' => ['access_token' => 'access-value', 'amount' => 100, 'accessToken' => 'other', 'paid' => true],
            'Authorization' => ['Bearer list-header'],
            'externalId' => 12345,
            'reuse_token' => 'card-token',
            'callback_token' => null,
            'token' => null,
            'list' => [['token' => 'in-list', 'password' => 'pass']],
            'frontend_finish_url' => 'https://shop.test/wc-api/x?reference=1&token=order-hash&type=finish',
        ];

        $this->assertSame(
            [
                'client_id' => 'client-id',
                'client_secret' => '*******',
                'grant_type' => 'refresh_token',
                'token_type' => 'bearer',
                'Refresh_Token' => '*******',
                'nested' => ['access_token' => '*******', 'amount' => 100, 'accessToken' => 'other', 'paid' => true],
                'Authorization' => '*******',
                'externalId' => 12345,
                'reuse_token' => '*******',
                'callback_token' => null,
                'token' => null,
                'list' => [['token' => '*******', 'password' => 'pass']],
                'frontend_finish_url' => 'https://shop.test/wc-api/x?reference=1&token=*******&type=finish',
            ],
            LogHelper::mask($data)
        );
    }

    /**
     * The SDK logs request headers as Request::getHeaders() returns them: keyed by header name. The Authorization
     * value is masked whatever its scheme, so Basic credentials are not logged either.
     */
    public function testAuthorizationHeaderIsMaskedWhateverTheScheme()
    {
        $this->assertSame(
            ['headers' => ['authorization' => '*******', 'Authorization' => '*******', 'Accept' => 'application/json']],
            LogHelper::mask([
                'headers' => [
                    'authorization' => 'Basic dXNlcjpwYXNz',
                    'Authorization' => 'Digest username="user"',
                    'Accept' => 'application/json',
                ],
            ])
        );
    }

    /**
     * Raw "Name: value" lines are not produced by the SDK. In them only Bearer tokens are recognised;
     * other schemes are kept as they are.
     */
    public function testMaskMasksHeaderLines()
    {
        $this->assertSame(
            [
                'User-agent: payever PHP SDK',
                'Content-Type: application/json',
                'Authorization: Bearer *******',
                'authorization: Basic dXNlcjpwYXNz',
                'X-Request: Bearer *******',
            ],
            LogHelper::mask([
                'User-agent: payever PHP SDK',
                'Content-Type: application/json',
                'Authorization: Bearer abc.def',
                'authorization: Basic dXNlcjpwYXNz',
                'X-Request: Bearer abc.def',
            ])
        );
    }

    /**
     * @param string $value
     * @param string $expected
     *
     * @dataProvider dataProviderStrings
     */
    public function testMaskMasksStrings($value, $expected)
    {
        $this->assertSame($expected, LogHelper::mask($value));
    }

    /**
     * @return array
     */
    public static function dataProviderStrings()
    {
        return [
            'empty' => ['', ''],
            'url without query' => [
                'https://example.com/api/payment/1',
                'https://example.com/api/payment/1',
            ],
            'url token' => [
                'https://example.com/file?token=abc123&size=2',
                'https://example.com/file?token=*******&size=2',
            ],
            'url access token and secret' => [
                'https://example.com/?access_token=abc&client_secret=def',
                'https://example.com/?access_token=*******&client_secret=*******',
            ],
            'url similar names stay' => [
                'https://example.com/?token_type=Bearer&tokens=1',
                'https://example.com/?token_type=Bearer&tokens=1',
            ],
            'url refresh token at the end' => [
                'https://example.com/?b=1&refresh_token=r.abc-1',
                'https://example.com/?b=1&refresh_token=*******',
            ],
            'url reuse token before ampersand' => [
                'https://example.com/?reuse_token=u-123&b=1',
                'https://example.com/?reuse_token=*******&b=1',
            ],
            'url refresh and reuse token names in any case' => [
                'https://example.com/?REFRESH_TOKEN=r&Reuse_Token=u',
                'https://example.com/?REFRESH_TOKEN=*******&Reuse_Token=*******',
            ],
            'url several sensitive and plain parameters' => [
                'https://example.com/?a=1&refresh_token=r&b=2&reuse_token=u&c=3&token=t',
                'https://example.com/?a=1&refresh_token=*******&b=2&reuse_token=*******&c=3&token=*******',
            ],
            'url similar refresh and reuse names stay' => [
                'https://example.com/?refresh_tokens=1&reuse_token_id=2&my_reuse_token=3',
                'https://example.com/?refresh_tokens=1&reuse_token_id=2&my_reuse_token=3',
            ],
            'json token response' => [
                '{"token_type":"bearer","access_token":"a.b-c","refresh_token": "d","expires_in":60}',
                '{"token_type":"bearer","access_token":"*******","refresh_token": "*******","expires_in":60}',
            ],
            'json key variants' => [
                '{"externalId":"5","reuse_token":"r","Client_Secret":"b","TOKEN":"c","tokens":"1","password":"e"}',
                '{"externalId":"5","reuse_token":"*******","Client_Secret":"*******","TOKEN":"*******",'
                    . '"tokens":"1","password":"e"}',
            ],
            'json null stays' => ['{"token":null}', '{"token":null}'],
            'url inside json' => [
                '{"frontend_finish_url":"https:\/\/shop.test\/?reference=1&token=order-hash"}',
                '{"frontend_finish_url":"https:\/\/shop.test\/?reference=1&token=*******"}',
            ],
            'json without secrets' => [
                '{"call":{"status":"success"},"result":[{"uuid":"962f0f6c","channel_type":"shop"}]}',
                '{"call":{"status":"success"},"result":[{"uuid":"962f0f6c","channel_type":"shop"}]}',
            ],
            'html' => ['<h1>Bad Gateway</h1>', '<h1>Bad Gateway</h1>'],
            'bearer in text' => ['sent with Bearer abc.def-ghi to payever', 'sent with Bearer ******* to payever'],
        ];
    }

    public function testMaskKeepsOtherScalars()
    {
        $this->assertSame(100, LogHelper::mask(100));
        $this->assertTrue(LogHelper::mask(true));
        $this->assertNull(LogHelper::mask(null));
    }

    public function testMaskNeverReturnsOriginalOnRegexFailure()
    {
        $limit = ini_get('pcre.backtrack_limit');
        $jit = ini_get('pcre.jit');
        ini_set('pcre.backtrack_limit', '1');
        ini_set('pcre.jit', '0');

        try {
            $value = 'not json Bearer secret-token ' . str_repeat('x', 1000);
            $result = LogHelper::mask($value);
        } finally {
            ini_set('pcre.backtrack_limit', $limit);
            ini_set('pcre.jit', $jit);
        }

        $this->assertSame('******* (1029 bytes)', $result);
    }

    public function testTraceWithoutArguments()
    {
        try {
            $this->throwWith('secret-value');
        } catch (\RuntimeException $exception) {
            $trace = LogHelper::traceWithoutArguments($exception);
        }

        $this->assertStringNotContainsString('secret-value', $trace);
        $this->assertStringStartsWith('#0 ' . __FILE__ . '(', $trace);
        $this->assertStringContainsString('): ' . __CLASS__ . '->throwWith()' . "\n", $trace);
        $this->assertSame(1, preg_match('/\n#\d+ \{main\}$/', $trace));
    }

    /**
     * @param string $value
     */
    private function throwWith($value)
    {
        throw new \RuntimeException('failed');
    }
}
