<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Payments\Http\MessageEntity\Payment\AttributesEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\DimensionsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PurchaseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionEntity;
use PHPUnit\Framework\TestCase;

/**
 * Checks that create payment fields get the JSON types the API expects from the values plugins pass.
 */
class CreatePaymentFieldTypesTest extends TestCase
{
    /**
     * @return array
     */
    public static function numberFieldProvider()
    {
        $fields = [
            [CartItemEntity::class, 'unitPrice'],
            [CartItemEntity::class, 'taxRate'],
            [CartItemEntity::class, 'quantity'],
            [CartItemEntity::class, 'totalAmount'],
            [CartItemEntity::class, 'totalTaxAmount'],
            [PurchaseEntity::class, 'amount'],
            [PurchaseEntity::class, 'deliveryFee'],
            [ShippingOptionEntity::class, 'price'],
            [ShippingOptionEntity::class, 'taxRate'],
            [ShippingOptionEntity::class, 'taxAmount'],
            [AttributesEntity::class, 'weight'],
            [DimensionsEntity::class, 'height'],
            [DimensionsEntity::class, 'width'],
            [DimensionsEntity::class, 'length'],
        ];
        $values = [
            'decimal string' => ['10.5000', 10.5],
            'negative string' => ['-5.00', -5.0],
            'int' => [2, 2],
            'int string' => ['2', 2],
            'float' => [1.25, 1.25],
            'empty string' => ['', null],
            'null' => [null, null],
        ];

        $cases = [];
        foreach ($fields as list($class, $property)) {
            foreach ($values as $label => list($value, $expected)) {
                $cases[substr(strrchr($class, '\\'), 1) . '::' . $property . ': ' . $label]
                    = [$class, $property, $value, $expected];
            }
        }

        return $cases;
    }

    /**
     * @dataProvider numberFieldProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     * @param mixed  $expected
     */
    public function testNumberFieldIsConverted($class, $property, $value, $expected)
    {
        $entity = (new $class())->{'set' . ucfirst($property)}($value);

        $this->assertSame($expected, $entity->{'get' . ucfirst($property)}());
    }

    public function testCartItemIdentifierIsSentAsString()
    {
        $this->assertSame('123', (new CartItemEntity())->setIdentifier(123)->getIdentifier());
    }

    public function testCartItemWithEmptyPriceIsInvalid()
    {
        $item = (new CartItemEntity())
            ->setName('Shirt')
            ->setIdentifier(12)
            ->setUnitPrice('')
            ->setQuantity('1')
            ->setTotalAmount('10.00');

        $this->assertFalse($item->isValid());
    }

    public function testCartItemFromPluginValuesSerializesNumbers()
    {
        $item = (new CartItemEntity())
            ->setName('Shirt')
            ->setIdentifier(12)
            ->setUnitPrice('10.0000')
            ->setQuantity('2.0000')
            ->setTotalAmount('20.00');

        $this->assertTrue($item->isValid());
        $this->assertSame(
            '{"name":"Shirt","unit_price":10.0,"quantity":2.0,"total_amount":20.0,"identifier":"12"}',
            json_encode($item->toArray(), JSON_PRESERVE_ZERO_FRACTION)
        );
    }
}
