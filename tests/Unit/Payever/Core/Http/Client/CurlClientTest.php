<?php

namespace Payever\Tests\Unit\Payever\Core\Http\Client;

use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\PayeverException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\Client\CurlClient;
use Payever\Sdk\Core\Http\Client\HttpRequest;
use Payever\Sdk\Core\Http\Request;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Http\Client\CurlClient
 */
class CurlClientTest extends TestCase
{
    public function testDefaultOptions()
    {
        $request = (new HttpRequest())
            ->setUrl('http://example.com/')
            ->setHeaders(['Authorization' => 'Bearer test', 'Accept' => 'application/json']);

        $this->assertEquals(
            [
                CURLOPT_HEADER         => 0,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_URL            => 'http://example.com/',
                CURLOPT_HTTPHEADER     => ['Authorization: Bearer test', 'Accept: application/json'],
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            ],
            $this->options(new CurlClient(), $request)
        );
    }

    /**
     * Constructor options override the defaults, and the request overrides constructor options.
     */
    public function testConstructorOptions()
    {
        $sender = new CurlClient([
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_URL => 'http://ignored',
        ]);
        $request = (new HttpRequest())->setUrl('http://example.com/')->setProtocolVersion('2.0');

        $options = $this->options($sender, $request);

        $this->assertFalse($options[CURLOPT_SSL_VERIFYPEER]);
        $this->assertSame('http://example.com/', $options[CURLOPT_URL]);
        $this->assertSame(5, $options[CURLOPT_TIMEOUT]);
        $this->assertSame(3, $options[CURLOPT_CONNECTTIMEOUT]);
        $this->assertSame(2, $options[CURLOPT_SSL_VERIFYHOST]);
        $this->assertSame(CURL_HTTP_VERSION_2_0, $options[CURLOPT_HTTP_VERSION]);
    }

    public static function protocolVersionProvider(): array
    {
        return [
            'HTTP/1.0' => [Request::HTTP_VERSION_1_0, CURL_HTTP_VERSION_1_0],
            'HTTP/1.1' => [Request::HTTP_VERSION_1_1, CURL_HTTP_VERSION_1_1],
            'HTTP/2' => [Request::HTTP_VERSION_2_0, CURL_HTTP_VERSION_2_0],
            'unknown falls back to HTTP/1.1' => ['3', CURL_HTTP_VERSION_1_1],
        ];
    }

    /**
     * The map uses numbers so that it does not need CURL_HTTP_VERSION_2_0 (missing with libcurl < 7.33).
     * The numbers must still match the values of the cURL constants.
     *
     * @dataProvider protocolVersionProvider
     */
    public function testProtocolVersionIsMappedToCurlValue(string $version, int $expected)
    {
        $request = (new HttpRequest())->setUrl('http://example.com/')->setProtocolVersion($version);

        $this->assertSame($expected, $this->options(new CurlClient(), $request)[CURLOPT_HTTP_VERSION]);
    }

    /**
     * Every protocol version a request accepts has a cURL value.
     */
    public function testEveryRequestProtocolVersionIsMapped()
    {
        $map = (new \ReflectionClass(CurlClient::class))->getConstant('CURL_HTTP_VERSIONS');

        $this->assertSame(Request::PROTOCOL_VERSIONS, array_keys($map));
    }

    public function testSendThrowsOnConnectionError()
    {
        try {
            (new CurlClient())->send((new HttpRequest())->setUrl('http://127.0.0.1:1/'));
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertInstanceOf(TransportException::class, $exception);
            $this->assertSame(CURLE_COULDNT_CONNECT, $exception->getCode());
            $this->assertSame(CURLE_COULDNT_CONNECT, $exception->getCurlErrorCode());
            $this->assertSame(0, $exception->getHttpCode());
        }
    }

    public function testDownloadThrowsOnConnectionError()
    {
        $filePointer = fopen('php://memory', 'w');

        try {
            (new CurlClient())->download((new HttpRequest())->setUrl('http://127.0.0.1:1/'), $filePointer);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertInstanceOf(TransportException::class, $exception);
            $this->assertSame(CURLE_COULDNT_CONNECT, $exception->getCode());
        } finally {
            fclose($filePointer);
        }
    }

    /**
     * curl_setopt_array() stops at the first option it cannot set. Sending the request anyway would lose
     * the method and body set after that option, so the request is not sent.
     */
    public function testSendThrowsWhenCurlRejectsAnOption()
    {
        $sender = new CurlClient([CURLOPT_IPRESOLVE => 99]);

        $this->assertRejectedOption(CURLE_BAD_FUNCTION_ARGUMENT, function () use ($sender) {
            $sender->send((new HttpRequest())->setUrl('http://127.0.0.1:1/')->setMethod('POST')->setBody('{}'));
        });
    }

    public function testDownloadThrowsWhenCurlRejectsAnOption()
    {
        $sender = new CurlClient([CURLOPT_IPRESOLVE => 99]);
        $filePointer = fopen('php://memory', 'w');

        try {
            $this->assertRejectedOption(CURLE_BAD_FUNCTION_ARGUMENT, function () use ($sender, $filePointer) {
                $sender->download((new HttpRequest())->setUrl('http://127.0.0.1:1/'), $filePointer);
            });
        } finally {
            fclose($filePointer);
        }
    }

    /**
     * On a libcurl built without HTTP/2 support, the HTTP/2 version is refused. The POST options
     * after it must not be dropped silently.
     */
    public function testRejectedHttpVersionStopsThePost()
    {
        $sender = new CurlClient();
        $options = $this->options($sender, (new HttpRequest())->setUrl('http://127.0.0.1:1/'));
        $options[CURLOPT_HTTP_VERSION] = 99;
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = '{"amount":10}';

        $exec = new \ReflectionMethod(CurlClient::class, 'exec');
        $exec->setAccessible(true);

        $this->assertRejectedOption(CURLE_UNSUPPORTED_PROTOCOL, function () use ($exec, $sender, $options) {
            $exec->invoke($sender, $options);
        });
    }

    private function assertRejectedOption(int $curlErrorCode, callable $call): void
    {
        try {
            $call();
            $this->fail('ConfigurationException expected');
        } catch (PayeverException $exception) {
            // A ConfigurationException, not a TransportException: the request was never sent and a retry cannot help.
            $this->assertInstanceOf(ConfigurationException::class, $exception);
            $this->assertSame($curlErrorCode, $exception->getCode());
            $this->assertSame(
                'Could not set cURL options: ' . curl_strerror($curlErrorCode),
                $exception->getMessage()
            );
        }
    }

    /**
     * @return array Merged cURL options of a request.
     */
    private function options(CurlClient $sender, HttpRequest $request, array $override = []): array
    {
        $method = new \ReflectionMethod(CurlClient::class, 'getOptions');
        $method->setAccessible(true);

        return $method->invoke($sender, $request, $override);
    }
}
