<?php

namespace Payever\Tests\Unit\Payever\Payments\Http;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\AttributesEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionDetailsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\SplitItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionEntity;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\SearchCompanyEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CancelItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\Call\CreatePaymentCall;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentRatesResult;

/**
 * Entity setters clear the field on an empty or invalid value, list setters on an empty one.
 */
class EmptyValueSettersTest extends TestCase
{
    /**
     * @return array
     */
    public static function entityFieldProvider()
    {
        return array(
            'AttributesEntity dimensions' => array(AttributesEntity::class, 'Dimensions'),
            'CartItemEntity attributes' => array(CartItemEntity::class, 'Attributes'),
            'CartItemEntity extraData' => array(CartItemEntity::class, 'ExtraData'),
            'CompanyCreditRequest company' => array(CompanyCreditRequest::class, 'Company'),
            'CompanySearchRequest address' => array(CompanySearchRequest::class, 'Address'),
            'CompanySearchRequest company' => array(CompanySearchRequest::class, 'Company'),
            'CreatePaymentCall paymentData' => array(CreatePaymentCall::class, 'PaymentData'),
            'CreatePaymentRequest attributes' => array(CreatePaymentRequest::class, 'Attributes'),
            'CreatePaymentRequest billingAddress' => array(CreatePaymentRequest::class, 'BillingAddress'),
            'CreatePaymentRequest channel' => array(CreatePaymentRequest::class, 'Channel'),
            'CreatePaymentRequest company' => array(CreatePaymentRequest::class, 'Company'),
            'CreatePaymentRequest customer' => array(CreatePaymentRequest::class, 'Customer'),
            'CreatePaymentRequest options' => array(CreatePaymentRequest::class, 'Options'),
            'CreatePaymentRequest paymentData' => array(CreatePaymentRequest::class, 'PaymentData'),
            'CreatePaymentRequest purchase' => array(CreatePaymentRequest::class, 'Purchase'),
            'CreatePaymentRequest seller' => array(CreatePaymentRequest::class, 'Seller'),
            'CreatePaymentRequest shippingAddress' => array(CreatePaymentRequest::class, 'ShippingAddress'),
            'CreatePaymentRequest shippingOption' => array(CreatePaymentRequest::class, 'ShippingOption'),
            'CreatePaymentRequest subscription' => array(CreatePaymentRequest::class, 'Subscription'),
            'CreatePaymentRequest urls' => array(CreatePaymentRequest::class, 'Urls'),
            'CreatePaymentRequest verify' => array(CreatePaymentRequest::class, 'Verify'),
            'CreateSettlementReportRequest filter' => array(CreateSettlementReportRequest::class, 'Filter'),
            'ListPaymentRatesResult specificData' => array(ListPaymentRatesResult::class, 'SpecificData'),
            'SearchCompanyEntity custom' => array(SearchCompanyEntity::class, 'Custom'),
            'ShippingGoodsPaymentRequest shippingDetails' => array(
                ShippingGoodsPaymentRequest::class,
                'ShippingDetails',
            ),
            'ShippingOptionDetailsEntity pickupLocation' => array(ShippingOptionDetailsEntity::class, 'PickupLocation'),
            'ShippingOptionEntity details' => array(ShippingOptionEntity::class, 'Details'),
            'SplitItemEntity amount' => array(SplitItemEntity::class, 'Amount'),
            'SubscriptionEntity recurring' => array(SubscriptionEntity::class, 'Recurring'),
            'VerifyPaymentRequest seller' => array(VerifyPaymentRequest::class, 'Seller'),
            'VerifyPaymentRequest verify' => array(VerifyPaymentRequest::class, 'Verify'),
        );
    }

    /**
     * @return array
     */
    public static function listFieldProvider()
    {
        return array(
            'CreatePaymentRequest cart' => array(CreatePaymentRequest::class, 'Cart'),
            'CreatePaymentRequest splits' => array(CreatePaymentRequest::class, 'Splits'),
            'CreateSettlementReportRequest fields' => array(CreateSettlementReportRequest::class, 'Fields'),
            'FilterEntity paymentMethods' => array(FilterEntity::class, 'PaymentMethods'),
            'CancelItemsPaymentRequest paymentItems' => array(CancelItemsPaymentRequest::class, 'PaymentItems'),
            'RefundItemsPaymentRequest paymentItems' => array(RefundItemsPaymentRequest::class, 'PaymentItems'),
            'ShippingGoodsPaymentRequest paymentItems' => array(ShippingGoodsPaymentRequest::class, 'PaymentItems'),
        );
    }

    /**
     * @return array
     */
    public static function paymentItemsProvider()
    {
        return array(
            'CancelItemsPaymentRequest' => array(CancelItemsPaymentRequest::class),
            'RefundItemsPaymentRequest' => array(RefundItemsPaymentRequest::class),
            'ShippingGoodsPaymentRequest' => array(ShippingGoodsPaymentRequest::class),
        );
    }

    /**
     * @return array
     */
    public static function deliveryFeeProvider()
    {
        return array(
            'CancelItemsPaymentRequest' => array(CancelItemsPaymentRequest::class),
            'RefundItemsPaymentRequest' => array(RefundItemsPaymentRequest::class),
            'ShippingGoodsPaymentRequest' => array(ShippingGoodsPaymentRequest::class),
        );
    }

    /**
     * @dataProvider entityFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testEmptyValueClearsEntity($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array('name' => 'test'));

        $this->assertInstanceOf(MessageEntity::class, $entity->{'get' . $field}());

        $entity->{'set' . $field}(null);

        $this->assertClearedEntity($entity, $field);
    }

    /**
     * @dataProvider entityFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testInvalidValueClearsEntityOrThrowsInRequest($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array('name' => 'test'));
        if (is_subclass_of($class, RequestEntity::class)) {
            $this->expectException(\Payever\Sdk\Core\Exception\ValidationException::class);
        }
        $entity->{'set' . $field}(5);

        $this->assertClearedEntity($entity, $field);
    }

    /**
     * Response entities return an empty entity for a cleared field, other entities null
     *
     * @param MessageEntity $entity
     * @param string        $field
     */
    private function assertClearedEntity(MessageEntity $entity, $field)
    {
        $value = $entity->{'get' . $field}();
        if ($entity instanceof ResponseEntity || $entity instanceof ResultEntity) {
            $this->assertInstanceOf(MessageEntity::class, $value);
            $this->assertSame(array(), $value->toArray());

            return;
        }

        $this->assertNull($value);
    }

    /**
     * @dataProvider entityFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testEntityInstanceIsKept($class, $field)
    {
        /** @var MessageEntity $source */
        $source = new $class();
        $source->{'set' . $field}(array('name' => 'test'));
        $value = $source->{'get' . $field}();

        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}($value);

        $this->assertSame($value, $entity->{'get' . $field}());
    }

    /**
     * @dataProvider listFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testEmptyValueClearsList($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array(array('name' => 'test')));

        $this->assertNotEmpty($entity->{'get' . $field}());

        $entity->{'set' . $field}(array());

        $this->assertNull($entity->{'get' . $field}());
    }

    /**
     * @dataProvider deliveryFeeProvider
     *
     * @param string $class
     */
    public function testDeliveryFeeIsNumberOrNull($class)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();

        $this->assertSame(4.99, $entity->setDeliveryFee('4.99')->getDeliveryFee());
        $this->assertSame(0, $entity->setDeliveryFee('0')->getDeliveryFee());
        $this->assertNull($entity->setDeliveryFee(null)->getDeliveryFee());

        $this->expectException(\Payever\Sdk\Core\Exception\ValidationException::class);
        $entity->setDeliveryFee('abc');
    }

    /**
     * Arrays, objects and entities all end up as PaymentItemEntity with the same data.
     *
     * @dataProvider paymentItemsProvider
     *
     * @param string $class
     */
    public function testPaymentItemsAreConvertedToEntities($class)
    {
        $entityItem = new PaymentItemEntity();
        $entityItem->setIdentifier('sku-4')->setQuantity(4);
        $items = array(
            array('identifier' => 'sku-1', 'quantity' => 1),
            (object) array('identifier' => 'sku-2', 'quantity' => 2),
            $entityItem,
        );

        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->setPaymentItems($items);

        $this->assertCount(3, $entity->getPaymentItems());
        $this->assertContainsOnlyInstancesOf(PaymentItemEntity::class, $entity->getPaymentItems());
        $this->assertSame(
            array(
                array('identifier' => 'sku-1', 'quantity' => 1),
                array('identifier' => 'sku-2', 'quantity' => 2),
                array('identifier' => 'sku-4', 'quantity' => 4),
            ),
            $entity->toArray()['payment_items']
        );

        $entity->setPaymentItems(array(array('identifier' => 'sku-3', 'quantity' => 3)));

        $this->assertCount(1, $entity->getPaymentItems());
        $this->assertInstanceOf(PaymentItemEntity::class, $entity->getPaymentItems()[0]);
        $this->assertSame(
            array(array('identifier' => 'sku-3', 'quantity' => 3)),
            $entity->toArray()['payment_items']
        );
    }
}
