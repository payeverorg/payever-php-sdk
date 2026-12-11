<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ChannelEntity;
use Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest;
use PHPUnit\Framework\TestCase;

/**
 * Class TermsPaymentRequestTest
 *
 * @see \Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest
 */
class TermsPaymentRequestTest extends TestCase
{
    public function testArrayChannelBecomesChannelEntity()
    {
        $request = new TermsPaymentRequest(['channel' => ['name' => 'pos', 'type' => 'self_checkout']]);

        $this->assertInstanceOf(ChannelEntity::class, $request->getChannel());
        $this->assertSame('pos', $request->getChannel()->getName());
        $this->assertSame(
            ['channel' => ['name' => 'pos', 'type' => 'self_checkout']],
            $request->toArray()
        );
    }

    public function testScalarChannelThrows()
    {
        $this->expectException(ValidationException::class);

        (new TermsPaymentRequest())->setChannel('junk');
    }
}
