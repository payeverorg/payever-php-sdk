<?php

namespace Payever\Tests\Unit\Payever\Core\Exception;

use Payever\Sdk\Core\Exception\CommunicationException;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Exception\CommunicationException
 */
class CommunicationExceptionTest extends TestCase
{
    public function testHttpCodeDefaultsToCode()
    {
        $exception = new CommunicationException('Not found', 404);

        $this->assertSame(404, $exception->getHttpCode());
    }

    public function testHttpCodeCanBeSet()
    {
        $exception = (new CommunicationException('Operation timed out', 28))
            ->setHttpCode(200);

        $this->assertSame(28, $exception->getCode());
        $this->assertSame(200, $exception->getHttpCode());
    }

    public function testHttpCodeCanBeSetToZero()
    {
        $exception = (new CommunicationException('Connection refused', 7))->setHttpCode(0);

        $this->assertSame(0, $exception->getHttpCode());
    }

    public function testIsNotRetryableByDefault()
    {
        $this->assertFalse((new CommunicationException('Error', 500))->isRetryable());
    }
}
