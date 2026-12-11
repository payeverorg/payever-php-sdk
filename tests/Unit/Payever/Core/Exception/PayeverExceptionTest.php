<?php

namespace Payever\Tests\Unit\Payever\Core\Exception;

use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\PayeverException;
use Payever\Sdk\Core\Exception\FileException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Action\ActionNotAllowedException;
use PHPUnit\Framework\TestCase;

/**
 * Every exception the SDK throws can be caught as PayeverException
 * and keeps its SPL parent.
 *
 * @see \Payever\Sdk\Core\Exception\PayeverException
 */
class PayeverExceptionTest extends TestCase
{
    /**
     * @return array
     */
    public static function exceptionProvider(): array
    {
        return [
            'configuration' => [new ConfigurationException('x'), \InvalidArgumentException::class],
            'communication' => [new CommunicationException('x'), \UnexpectedValueException::class],
            'api' => [ApiException::fromResponse(500, 'x'), \UnexpectedValueException::class],
            'transport' => [TransportException::fromCurlError(7, 'x'), \UnexpectedValueException::class],
            'validation' => [ValidationException::forEntity(null), \RuntimeException::class],
            'file' => [new FileException('x'), \RuntimeException::class],
            'action not allowed' => [new ActionNotAllowedException('x'), \Exception::class],
        ];
    }

    /**
     * @dataProvider exceptionProvider
     *
     * @param \Throwable $exception
     * @param string     $splParent
     */
    public function testImplementsTheInterfaceAndKeepsItsParent(\Throwable $exception, string $splParent)
    {
        $this->assertInstanceOf(PayeverException::class, $exception);
        $this->assertInstanceOf($splParent, $exception);
    }
}
