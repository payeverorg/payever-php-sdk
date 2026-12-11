<?php

namespace Payever\Tests\Unit\Payever\Core\Exception;

use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\TransportException;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Exception\TransportException
 */
class TransportExceptionTest extends TestCase
{
    public function testFromCurlError()
    {
        $exception = TransportException::fromCurlError(CURLE_OPERATION_TIMEDOUT, 'Operation timed out', 200);

        $this->assertSame('Operation timed out', $exception->getMessage());
        $this->assertSame(CURLE_OPERATION_TIMEDOUT, $exception->getCode());
        $this->assertSame(CURLE_OPERATION_TIMEDOUT, $exception->getCurlErrorCode());
        $this->assertSame(200, $exception->getHttpCode());
        $this->assertTrue($exception->isTimeout());
        $this->assertTrue($exception->isRetryable());
    }

    public function testHttpCodeDefaultsToZero()
    {
        $exception = TransportException::fromCurlError(CURLE_COULDNT_CONNECT, 'Connection refused');

        $this->assertSame(0, $exception->getHttpCode());
        $this->assertFalse($exception->isTimeout());
    }

    public function testIsBackwardCompatible()
    {
        $exception = TransportException::fromCurlError(CURLE_COULDNT_CONNECT, 'Connection refused');

        $this->assertInstanceOf(CommunicationException::class, $exception);
        $this->assertInstanceOf(\UnexpectedValueException::class, $exception);
    }
}
