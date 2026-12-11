<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity\Settlement\Filter;

use Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter\PaymentMethodEntity;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter\PaymentMethodEntity
 */
class PaymentMethodEntityTest extends TestCase
{
    public function testToArrayOmitsUnsetName()
    {
        $this->assertSame([], (new PaymentMethodEntity())->toArray());
        $this->assertSame(['name' => 'paypal'], (new PaymentMethodEntity(['name' => 'paypal']))->toArray());
    }
}
