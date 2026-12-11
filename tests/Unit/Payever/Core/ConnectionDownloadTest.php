<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\FileException;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingLogger;
use PHPUnit\Framework\TestCase;

/**
 * A failed download must not leave an error body or partial data at the save path
 * and must not destroy an existing file there.
 * Uses a local PHP built-in server and the default HTTP sender (CurlClient).
 *
 * @see \Payever\Sdk\Core\Connection::download()
 */
class ConnectionDownloadTest extends TestCase
{
    /** @var resource|null */
    private static $server;

    /** @var string */
    private static $serverDirectory;

    /** @var string */
    private static $baseUrl;

    /** @var string */
    private $directory;

    public static function setUpBeforeClass(): void
    {
        self::$serverDirectory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_dl_server_' . uniqid('', true);
        mkdir(self::$serverDirectory);
        file_put_contents(
            self::$serverDirectory . DIRECTORY_SEPARATOR . 'router.php',
            '<?php
            if (strpos($_SERVER["REQUEST_URI"], "/ok") === 0) {
                header("Content-Type: application/pdf");
                echo "%PDF-1.4 contract";
            } else {
                http_response_code(404);
                header("Content-Type: application/json");
                echo "{\"error\":\"Not Found\"}";
            }'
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
        self::removeDirectory(self::$serverDirectory);
    }

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_dl_test_' . uniqid('', true);
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        self::removeDirectory($this->directory);
    }

    public function testSuccessfulDownloadWritesFileAndLeavesNoTemporaryFile()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';

        $this->createClient()->download(self::$baseUrl . 'ok', $savePath);

        $this->assertSame('%PDF-1.4 contract', file_get_contents($savePath));
        $this->assertSame(array('contract.pdf'), $this->listDirectory());
    }

    public function testDebugLogHasUrlAndSavePath()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';
        $logger = new RecordingLogger();

        (new Connection(new ClientConfiguration(), null, $logger))->download(self::$baseUrl . 'ok', $savePath);

        $this->assertSame(
            array(
                array('debug', 'HTTP download Request ' . self::$baseUrl . 'ok ' . $savePath, array()),
                array('debug', 'HTTP Download Response ' . $savePath, array('httpCode' => 200)),
            ),
            $logger->records
        );
    }

    public function testSuccessfulDownloadReplacesExistingFile()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';
        file_put_contents($savePath, 'old');

        $this->createClient()->download(self::$baseUrl . 'ok', $savePath);

        $this->assertSame('%PDF-1.4 contract', file_get_contents($savePath));
        $this->assertSame(array('contract.pdf'), $this->listDirectory());
    }

    public function testHttpErrorLeavesNoFile()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';

        try {
            $this->createClient()->download(self::$baseUrl . 'missing', $savePath);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame(404, $exception->getCode());
        }

        $this->assertSame(array(), $this->listDirectory());
    }

    public function testHttpErrorKeepsExistingFile()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';
        file_put_contents($savePath, 'old contract');

        try {
            $this->createClient()->download(self::$baseUrl . 'missing', $savePath);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame(404, $exception->getCode());
        }

        $this->assertSame('old contract', file_get_contents($savePath));
        $this->assertSame(array('contract.pdf'), $this->listDirectory());
    }

    public function testConnectionErrorLeavesNoFile()
    {
        $savePath = $this->directory . DIRECTORY_SEPARATOR . 'contract.pdf';

        try {
            $this->createClient()->download(sprintf('http://127.0.0.1:%d/ok', self::findFreePort()), $savePath);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame(CURLE_COULDNT_CONNECT, $exception->getCode());
        }

        $this->assertSame(array(), $this->listDirectory());
    }

    public function testDirectorySavePathIsRejected()
    {
        $this->expectException(FileException::class);
        $this->expectExceptionMessage('The save path cannot be a directory');

        $this->createClient()->download(self::$baseUrl . 'ok', $this->directory);
    }

    /**
     * @return Connection
     */
    private function createClient()
    {
        return new Connection(new ClientConfiguration());
    }

    /**
     * @return string[]
     */
    private function listDirectory()
    {
        return array_values(array_diff(scandir($this->directory), array('.', '..')));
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

    /**
     * @param string $directory
     */
    private static function removeDirectory($directory)
    {
        if (!is_dir($directory)) {
            return;
        }
        foreach (array_diff(scandir($directory), array('.', '..')) as $file) {
            unlink($directory . DIRECTORY_SEPARATOR . $file);
        }
        rmdir($directory);
    }
}
