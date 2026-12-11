<?php

namespace Payever\Tests\Unit\Payever\Core\Http\MessageEntity;

use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\SplitItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FieldEntity;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CancelItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimUploadPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateReferenceRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentsResponse;
use PHPUnit\Framework\TestCase;

/**
 * Request typed fields reject a value they can't convert, and lists reject lost items.
 * So a lost list never means "all items" and a bad value is never dropped.
 *
 * @see \Payever\Sdk\Core\Http\MessageEntity\RequestEntity::convertField()
 */
class RequestEntityTest extends TestCase
{
    /**
     * @return array
     */
    public static function listFieldProvider()
    {
        return [
            'shipping goods items' => [ShippingGoodsPaymentRequest::class, 'paymentItems', PaymentItemEntity::class],
            'refund items' => [RefundItemsPaymentRequest::class, 'paymentItems', PaymentItemEntity::class],
            'cancel items' => [CancelItemsPaymentRequest::class, 'paymentItems', PaymentItemEntity::class],
            'settlement report fields' => [CreateSettlementReportRequest::class, 'fields', FieldEntity::class],
            'create payment cart' => [CreatePaymentRequest::class, 'cart', CartItemEntity::class],
            'create payment splits' => [CreatePaymentRequest::class, 'splits', SplitItemEntity::class],
        ];
    }

    /**
     * @return array
     */
    public static function notListProvider()
    {
        $cases = [];
        foreach (self::listFieldProvider() as $name => list($class, $property, $itemClass)) {
            $values = [
                'one entity' => new $itemClass(),
                'one array' => ['name' => 'item'],
                'string' => 'abc',
                'number' => 5,
                'only invalid items' => ['a', 5],
                'only empty items' => [[]],
            ];
            foreach ($values as $label => $value) {
                $cases[$name . ': ' . $label] = [$class, $property, $value];
            }
        }

        return $cases;
    }

    /**
     * @dataProvider notListProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testValueThatIsNotListThrows($class, $property, $value)
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage(sprintf('Invalid value for %s::$%s', $class, $property));

        (new $class())->{'set' . ucfirst($property)}($value);
    }

    /**
     * @dataProvider notListProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testLoadThrowsForValueThatIsNotList($class, $property, $value)
    {
        $this->expectException(ValidationException::class);

        new $class([$property => $value]);
    }

    /**
     * @return array
     */
    public static function emptyValueProvider()
    {
        $cases = [];
        foreach (self::listFieldProvider() as $name => list($class, $property)) {
            foreach (['null' => null, "''" => '', '[]' => []] as $label => $value) {
                $cases[$name . ': ' . $label] = [$class, $property, $value];
            }
            $cases[$name . ': empty object'] = [$class, $property, new \stdClass()];
        }

        return $cases;
    }

    /**
     * @dataProvider emptyValueProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testEmptyValueClearsList($class, $property, $value)
    {
        $request = new $class();
        $request->{'set' . ucfirst($property)}([['name' => 'item']]);
        $request->{'set' . ucfirst($property)}($value);

        $this->assertNull($request->{'get' . ucfirst($property)}());
    }

    /**
     * @dataProvider listFieldProvider
     *
     * @param string $class
     * @param string $property
     * @param string $itemClass
     */
    public function testListIsAccepted($class, $property, $itemClass)
    {
        $request = new $class();
        $request->{'set' . ucfirst($property)}([['name' => 'item'], new $itemClass()]);

        $this->assertCount(2, $request->{'get' . ucfirst($property)}());
        $this->assertContainsOnlyInstancesOf($itemClass, $request->{'get' . ucfirst($property)}());
    }

    /**
     * @return array
     */
    public static function lostItemProvider()
    {
        $cases = [];
        foreach (self::listFieldProvider() as $name => list($class, $property)) {
            $values = [
                'one invalid item' => [['name' => 'item'], 'junk'],
                'one number item' => [['name' => 'item'], 5],
                'one empty item' => [['name' => 'item'], []],
                'keyed list with invalid item' => ['a' => ['name' => 'item'], 'b' => 'junk'],
            ];
            foreach ($values as $label => $value) {
                $cases[$name . ': ' . $label] = [$class, $property, $value];
            }
        }

        return $cases;
    }

    /**
     * @dataProvider lostItemProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testListWithLostItemThrows($class, $property, $value)
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage(sprintf('Invalid value for %s::$%s', $class, $property));

        (new $class())->{'set' . ucfirst($property)}($value);
    }

    /**
     * @dataProvider listFieldProvider
     *
     * @param string $class
     * @param string $property
     */
    public function testNullItemIsSkipped($class, $property)
    {
        $request = new $class();
        $request->{'set' . ucfirst($property)}([['name' => 'item'], null]);

        $this->assertCount(1, $request->{'get' . ucfirst($property)}());
    }

    /**
     * @return array
     */
    public static function invalidTypedValueProvider()
    {
        return [
            'date' => [CreatePaymentRequest::class, 'expiresAt', 'not a date'],
            'date as false' => [CreatePaymentRequest::class, 'expiresAt', false],
            'float' => [ShippingGoodsPaymentRequest::class, 'deliveryFee', 'abc'],
            'entity as string' => [ShippingGoodsPaymentRequest::class, 'shippingDetails', 'abc'],
            'entity as JSON string' => [VerifyPaymentRequest::class, 'verify', '{"type":"code"}'],
            'entity as number' => [UpdateSubscriptionRequest::class, 'recurring', 5],
            'entity as list' => [CreatePaymentRequest::class, 'billingAddress', [['city' => 'Berlin']]],
            'float as text' => [RefundPaymentRequest::class, 'amount', 'abc'],
            'float as empty string' => [RefundPaymentRequest::class, 'amount', ''],
            'float as bool' => [RefundPaymentRequest::class, 'amount', true],
            'int as text' => [ListPaymentsRequest::class, 'limit', 'abc'],
            'int as fraction' => [ListPaymentsRequest::class, 'limit', 1.5],
            'int as fraction with whitespace' => [ListPaymentsRequest::class, 'limit', '1.5 '],
            'int as number with text' => [ListPaymentsRequest::class, 'limit', '2 x'],
            'float as blank string' => [RefundPaymentRequest::class, 'amount', ' '],
            'int as empty string' => [ListPaymentsRequest::class, 'limit', ''],
            'string as float' => [UpdateReferenceRequest::class, 'reference', 1.5],
            'string as bool' => [UpdateReferenceRequest::class, 'reference', true],
            'string as array' => [PaymentItemEntity::class, 'identifier', ['sku']],
            'base64 as text' => [ClaimUploadPaymentRequest::class, 'base64Content', 'not base64!'],
            'base64 as int' => [ClaimUploadPaymentRequest::class, 'base64Content', 5],
            'bool as text' => [ClaimPaymentRequest::class, 'isFraud', 'maybe'],
            'bool as number 2' => [ClaimPaymentRequest::class, 'isFraud', 2],
            'bool as empty string' => [ClaimPaymentRequest::class, 'isFraud', ''],
            'bool as blank string' => [ClaimPaymentRequest::class, 'isFraud', ' '],
            'bool as array' => [ClaimPaymentRequest::class, 'isFraud', [true]],
        ];
    }

    /**
     * @dataProvider invalidTypedValueProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testTypedFieldThrowsForInvalidValue($class, $property, $value)
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage(sprintf('Invalid value for %s::$%s', $class, $property));

        (new $class())->{'set' . ucfirst($property)}($value);
    }

    /**
     * @return array
     */
    public static function validTypedValueProvider()
    {
        return [
            'date' => [CreatePaymentRequest::class, 'expiresAt', '2027-01-01T10:00:00+00:00'],
            'float as string' => [ShippingGoodsPaymentRequest::class, 'deliveryFee', '4.99'],
            'float zero' => [ShippingGoodsPaymentRequest::class, 'deliveryFee', 0],
            'entity as decoded object' => [VerifyPaymentRequest::class, 'verify', json_decode('{"type":"code"}')],
        ];
    }

    /**
     * @dataProvider validTypedValueProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     */
    public function testTypedFieldAcceptsValidValue($class, $property, $value)
    {
        $request = (new $class())->{'set' . ucfirst($property)}($value);

        $this->assertNotNull($request->{'get' . ucfirst($property)}());
    }

    /**
     * @return array
     */
    public static function convertedScalarProvider()
    {
        return [
            'float from string' => [RefundPaymentRequest::class, 'amount', '10.50', 10.5],
            'float from string with whitespace' => [RefundPaymentRequest::class, 'amount', "10.50\n", 10.5],
            'int from string with whitespace' => [ListPaymentsRequest::class, 'limit', '20 ', 20],
            'int stays int' => [RefundPaymentRequest::class, 'amount', 10, 10],
            'float null' => [RefundPaymentRequest::class, 'amount', null, null],
            'int from string' => [ListPaymentsRequest::class, 'limit', '20', 20],
            'int from whole float string' => [ListPaymentsRequest::class, 'limit', '2.0000', 2],
            'int from whole float' => [ListPaymentsRequest::class, 'limit', 2.0, 2],
            'float quantity' => [PaymentItemEntity::class, 'quantity', 1.5, 1.5],
            'string from int' => [UpdateReferenceRequest::class, 'reference', 1001, '1001'],
            'string empty' => [PaymentItemEntity::class, 'identifier', '', ''],
            'base64' => [ClaimUploadPaymentRequest::class, 'base64Content', 'aGVsbG8=', 'aGVsbG8='],
            'bool' => [ClaimPaymentRequest::class, 'isFraud', false, false],
            'bool from string' => [ClaimPaymentRequest::class, 'isFraud', 'yes', true],
            'bool from int' => [ClaimPaymentRequest::class, 'isFraud', 0, false],
            'bool null' => [ClaimPaymentRequest::class, 'isFraud', null, null],
        ];
    }

    /**
     * @dataProvider convertedScalarProvider
     *
     * @param string $class
     * @param string $property
     * @param mixed  $value
     * @param mixed  $expected
     */
    public function testScalarFieldIsConverted($class, $property, $value, $expected)
    {
        $request = (new $class())->{'set' . ucfirst($property)}($value);

        $this->assertSame($expected, $request->{'get' . ucfirst($property)}());
    }

    /**
     * @return array
     */
    public static function notListForDefaultListProvider()
    {
        return [
            'string' => ['abc'],
            'number' => [42],
            'broken JSON' => ['{broken'],
            'one array' => [['name' => 'item']],
            'only invalid items' => [['a', 5]],
        ];
    }

    /**
     * @dataProvider notListForDefaultListProvider
     *
     * @param mixed $value
     */
    public function testListWithDefaultThrowsForValueThatIsNotList($value)
    {
        $this->expectException(ValidationException::class);

        $this->makeRequestWithDefaultList()->setItems($value);
    }

    public function testListWithDefaultIsEmptyForEmptyValue()
    {
        foreach ([null, '', [], new \stdClass()] as $value) {
            $this->assertSame([], $this->makeRequestWithDefaultList()->setItems($value)->getItems());
        }
    }

    /**
     * Returns a request with a list field that defaults to [], like the response lists.
     *
     * @return RequestEntity
     */
    private function makeRequestWithDefaultList(): RequestEntity
    {
        return new class () extends RequestEntity {
            /** @var PaymentItemEntity[] $items */
            protected $items;

            /**
             * {@inheritdoc}
             */
            protected function getFieldTypes(): array
            {
                return ['items' => [PaymentItemEntity::class, []]];
            }
        };
    }

    public function testResponseListStaysLenient()
    {
        $response = new ListPaymentsResponse();
        $response->setResult('abc');

        $this->assertSame([], $response->getResult());

        $response->setResult(['id' => 'payment-1']);

        $this->assertSame([], $response->getResult());
    }
}
