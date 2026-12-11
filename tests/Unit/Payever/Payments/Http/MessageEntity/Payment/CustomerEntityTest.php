<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Core\Validation\EntityValidator;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * Class CustomerEntityTest
 *
 * @see \Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity
 */
class CustomerEntityTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'type' => 'personal',
        'gender' => 'male',
        'birthdate' => self::DEFAULT_STUB_DATE,
        'phone' => '1234567890',
        'email' => 'test@example.com',
        'social_security_number' => '1234567890',
    );

    public function getEntity()
    {
        return new CustomerEntity();
    }

    public function testCustomerWithoutEmailAndPhoneMissesEmail()
    {
        $customer = new CustomerEntity(['type' => 'personal']);

        $this->assertFalse($customer->isValid());
        $this->assertSame(['email'], EntityValidator::getMissingFields($customer));
    }

    public function testCustomerWithEmailOnlyIsValid()
    {
        $customer = new CustomerEntity(['type' => 'personal', 'email' => 'test@example.com']);

        $this->assertTrue($customer->isValid());
        $this->assertSame([], EntityValidator::getMissingFields($customer));
    }

    public function testCustomerWithPhoneOnlyIsValid()
    {
        $customer = new CustomerEntity(['type' => 'personal', 'phone' => '1234567890']);

        $this->assertTrue($customer->isValid());
        $this->assertSame([], EntityValidator::getMissingFields($customer));
    }
}
