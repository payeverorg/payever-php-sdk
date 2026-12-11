<?php

namespace Payever\Tests\Unit\Payever\Core\Http\Client;

use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\Client\CurlClient;
use Payever\Sdk\Core\Http\Client\HttpRequest;
use PHPUnit\Framework\TestCase;

/**
 * What CurlClient really puts on the wire: method, body and headers for send(), and the file,
 * options and timeouts for download(). Uses a local PHP built-in server that echoes the request.
 *
 * @see \Payever\Sdk\Core\Http\Client\CurlClient
 */
class CurlClientHttpTest extends TestCase
{
    /** @var resource|null */
    private static $server;

    /** @var string */
    private static $serverDirectory;

    /** @var string */
    private static $baseUrl;

    public static function setUpBeforeClass(): void
    {
        self::$serverDirectory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_curl_server_' . uniqid('', true);
        mkdir(self::$serverDirectory);
        file_put_contents(
            self::$serverDirectory . DIRECTORY_SEPARATOR . 'router.php',
            '<?php
            if (strpos($_SERVER["REQUEST_URI"], "/slow") === 0) {
                usleep(1500000);
                echo "slow body";
                return;
            }
            http_response_code(201);
            header("Content-Type: application/json");
            echo json_encode(array(
                "method" => $_SERVER["REQUEST_METHOD"],
                "body" => file_get_contents("php://input"),
                "post" => $_POST,
                "x_test" => isset($_SERVER["HTTP_X_TEST"]) ? $_SERVER["HTTP_X_TEST"] : null,
                "user_agent" => isset($_SERVER["HTTP_USER_AGENT"]) ? $_SERVER["HTTP_USER_AGENT"] : null,
            ));'
        );

        $port = self::findFreePort();
        $command = sprintf(
            '%s -S 127.0.0.1:%d %s',
            escapeshellarg(PHP_BINARY),
            $port,
            escapeshellarg(self::$serverDirectory . DIRECTORY_SEPARATOR . 'router.php')
        );
        self::$server = proc_open(
            'exec ' . $command,
            array(1 => array('file', '/dev/null', 'w'), 2 => array('file', '/dev/null', 'w')),
            $pipes
        );
        self::$baseUrl = sprintf('http://127.0.0.1:%d/', $port);

        $deadline = microtime(true) + 5;
        while (microtime(true) < $deadline) {
            $socket = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.1);
            if ($socket) {
                fclose($socket);

                return;
            }
            usleep(50000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$server) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
        @unlink(self::$serverDirectory . DIRECTORY_SEPARATOR . 'router.php');
        @rmdir(self::$serverDirectory);
    }

    public static function sendProvider(): array
    {
        return [
            'GET without body' => ['GET', null, ''],
            'POST' => ['POST', '{"amount":10}', '{"amount":10}'],
            'PUT' => ['PUT', '{"amount":10}', '{"amount":10}'],
            'PATCH' => ['PATCH', '{"amount":10}', '{"amount":10}'],
            'DELETE' => ['DELETE', '{"amount":10}', '{"amount":10}'],
            'POST with empty string body' => ['POST', '', ''],
        ];
    }

    /**
     * @dataProvider sendProvider
     */
    public function testSendUsesMethodAndBody(string $method, ?string $body, string $receivedBody)
    {
        $request = (new HttpRequest())
            ->setUrl(self::$baseUrl . 'echo')
            ->setMethod($method)
            ->setHeaders(['Content-Type' => 'application/json', 'X-Test' => 'header value'])
            ->setBody($body);

        $response = (new CurlClient())->send($request);

        $this->assertSame(201, $response->getStatusCode());
        $echo = json_decode($response->getBody(), true);
        $this->assertSame($method, $echo['method']);
        $this->assertSame($receivedBody, $echo['body']);
        $this->assertSame('header value', $echo['x_test']);
    }

    /**
     * An array body (no JSON or form Content-Type) is sent as multipart/form-data fields.
     */
    public function testSendPostsArrayBodyAsFormFields()
    {
        $request = (new HttpRequest())
            ->setUrl(self::$baseUrl . 'echo')
            ->setMethod('POST')
            ->setBody(['amount' => '10', 'reason' => 'damaged']);

        $echo = json_decode((new CurlClient())->send($request)->getBody(), true);

        $this->assertSame('POST', $echo['method']);
        $this->assertSame(['amount' => '10', 'reason' => 'damaged'], $echo['post']);
    }

    /**
     * The body goes to the stream, not into the response. Constructor options still apply.
     */
    public function testDownloadWritesBodyToStreamWithConstructorOptions()
    {
        $sender = new CurlClient([CURLOPT_USERAGENT => 'custom-agent']);
        $stream = fopen('php://memory', 'w+');

        try {
            $response = $sender->download(
                (new HttpRequest())->setUrl(self::$baseUrl . 'echo')->setHeaders(['X-Test' => 'download']),
                $stream
            );

            rewind($stream);
            $echo = json_decode(stream_get_contents($stream), true);
        } finally {
            fclose($stream);
        }

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('', $response->getBody());
        $this->assertSame('GET', $echo['method']);
        $this->assertSame('download', $echo['x_test']);
        $this->assertSame('custom-agent', $echo['user_agent']);
    }

    /**
     * The constructor timeout applies to send(), but download() replaces it with its own longer timeout.
     */
    public function testDownloadOverridesConstructorTimeout()
    {
        $sender = new CurlClient([CURLOPT_TIMEOUT => 1]);
        $request = (new HttpRequest())->setUrl(self::$baseUrl . 'slow');

        try {
            $sender->send($request);
            $this->fail('send() should time out after the constructor timeout');
        } catch (TransportException $exception) {
            $this->assertSame(CURLE_OPERATION_TIMEDOUT, $exception->getCurlErrorCode());
        }

        $stream = fopen('php://memory', 'w+');
        try {
            $response = $sender->download($request, $stream);
            rewind($stream);
            $this->assertSame('slow body', stream_get_contents($stream));
            $this->assertSame(200, $response->getStatusCode());
        } finally {
            fclose($stream);
        }
    }

    /**
     * @return int
     */
    private static function findFreePort()
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $name = stream_socket_get_name($socket, false);
        fclose($socket);

        return (int) substr($name, strrpos($name, ':') + 1);
    }
}
