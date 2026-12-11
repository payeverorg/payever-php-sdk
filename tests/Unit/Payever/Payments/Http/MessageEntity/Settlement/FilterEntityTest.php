<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity\Settlement;

use Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter\PaymentMethodEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity
 */
class FilterEntityTest extends TestCase
{
    /**
     * @return array
     */
    public static function paymentMethodsProvider()
    {
        return array(
            'names' => array(array('paypal')),
            'arrays' => array(array(array('name' => 'paypal'))),
            'decoded objects' => array(json_decode('[{"name":"paypal"}]')),
            'entities' => array(array((new PaymentMethodEntity())->setName('paypal'))),
        );
    }

    /**
     * @dataProvider paymentMethodsProvider
     *
     * @param mixed $paymentMethods
     */
    public function testPaymentMethodsAreNotNested($paymentMethods)
    {
        $filter = (new FilterEntity())->setPaymentMethods($paymentMethods);

        $this->assertEquals(array('payment_methods' => array(array('name' => 'paypal'))), $filter->toArray());
    }

    public function testLoadFromDecodedApiData()
    {
        $filter = new FilterEntity(json_decode('{"currency":"EUR","payment_methods":[{"name":"paypal"}]}'));

        $this->assertEquals(
            array('currency' => 'EUR', 'payment_methods' => array(array('name' => 'paypal'))),
            $filter->toArray()
        );
    }
}
