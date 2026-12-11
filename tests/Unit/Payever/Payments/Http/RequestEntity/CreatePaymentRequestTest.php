<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\AttributesEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ChannelEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CompanyEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\OptionsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PurchaseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\SellerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\SplitItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\UrlsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\VerifyEntity;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;

/**
 * Class CreatePaymentV3RequestTest
 *
 * @see \Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest
 */
class CreatePaymentRequestTest extends TestCase
{
    public function testMethods()
    {
        $request = new CreatePaymentRequest();

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setChannel(new ChannelEntity())
        );
        $this->assertInstanceOf(
            ChannelEntity::class,
            $request->getChannel()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setPurchase(new PurchaseEntity())
        );
        $this->assertInstanceOf(PurchaseEntity::class, $request->getPurchase());

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setCustomer(new CustomerEntity())
        );
        $this->assertInstanceOf(
            CustomerEntity::class,
            $request->getCustomer()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setCompany(new CompanyEntity())
        );
        $this->assertInstanceOf(
            CompanyEntity::class,
            $request->getCompany()
        );
        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setShippingOption(new ShippingOptionEntity())
        );
        $this->assertInstanceOf(
            ShippingOptionEntity::class,
            $request->getShippingOption()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setShippingAddress(new CustomerAddressEntity())
        );
        $this->assertInstanceOf(
            CustomerAddressEntity::class,
            $request->getShippingAddress()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setBillingAddress(new CustomerAddressEntity())
        );
        $this->assertInstanceOf(
            CustomerAddressEntity::class,
            $request->getBillingAddress()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setAttributes(new AttributesEntity())
        );
        $this->assertInstanceOf(
            AttributesEntity::class,
            $request->getAttributes()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setUrls(new UrlsEntity())
        );
        $this->assertInstanceOf(
            UrlsEntity::class,
            $request->getUrls()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setSeller(new SellerEntity())
        );
        $this->assertInstanceOf(
            SellerEntity::class,
            $request->getSeller()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setOptions(new OptionsEntity())
        );
        $this->assertInstanceOf(
            OptionsEntity::class,
            $request->getOptions()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setPaymentData(new PaymentDataEntity())
        );
        $this->assertInstanceOf(
            PaymentDataEntity::class,
            $request->getPaymentData()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setExpiresAt('now')
        );
        $this->assertInstanceOf(
            \DateTime::class,
            $request->getExpiresAt()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setVerify(new VerifyEntity())
        );
        $this->assertInstanceOf(
            VerifyEntity::class,
            $request->getVerify()
        );

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setSplits([new SplitItemEntity()])
        );
        $this->assertIsArray($request->getSplits());

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setCart([new CartItemEntity()])
        );
        $this->assertIsArray($request->getCart());
    }

    public function testSubscriptionAndTokenOptions()
    {
        $request = new CreatePaymentRequest();

        $this->assertInstanceOf(
            CreatePaymentRequest::class,
            $request->setSubscription(array('mode' => 'subscription', 'recurring' => array('interval_unit' => 'month')))
        );
        $this->assertInstanceOf(SubscriptionEntity::class, $request->getSubscription());
        $this->assertEquals('month', $request->getSubscription()->getRecurring()->getIntervalUnit());

        $options = new OptionsEntity();
        $options->setReusable(true)->setAllowTokens(false);
        $this->assertTrue($options->getReusable());
        $this->assertFalse($options->getAllowTokens());
    }

    public function testLoadedRequestConvertsNestedDataAndSerializesToExactPayload()
    {
        $request = new CreatePaymentRequest($this->getValidRequestData());

        $this->assertInstanceOf(ChannelEntity::class, $request->getChannel());
        $this->assertInstanceOf(PurchaseEntity::class, $request->getPurchase());
        $this->assertInstanceOf(CustomerEntity::class, $request->getCustomer());
        $this->assertInstanceOf(CustomerAddressEntity::class, $request->getBillingAddress());
        $this->assertInstanceOf(UrlsEntity::class, $request->getUrls());
        $this->assertInstanceOf(\DateTime::class, $request->getExpiresAt());
        $this->assertCount(2, $request->getCart());
        $this->assertContainsOnlyInstancesOf(CartItemEntity::class, $request->getCart());
        $this->assertTrue($request->isValid());

        // Keys follow the property order; nested entities and the date are serialised.
        $this->assertSame(
            [
                'channel' => ['name' => 'api', 'source' => 'php-sdk'],
                'purchase' => ['amount' => 150.5, 'currency' => 'EUR', 'delivery_fee' => 0.5],
                'customer' => ['type' => 'person', 'email' => 'buyer@example.com'],
                'billing_address' => [
                    'first_name' => 'Jane',
                    'last_name' => 'Doe',
                    'street' => 'Main Street 1',
                    'zip' => '10115',
                    'country' => 'DE',
                    'city' => 'Berlin',
                ],
                'urls' => ['success' => 'https://shop.example/success'],
                'expires_at' => '2026-12-31T10:00:00+00:00',
                'reference' => 'order-1001',
                'cart' => [
                    ['name' => 'Shirt', 'unit_price' => 100.0, 'quantity' => 1, 'total_amount' => 100.0,
                        'identifier' => 'sku-1'],
                    ['name' => 'Socks', 'unit_price' => 25.0, 'quantity' => 2, 'total_amount' => 50.0,
                        'identifier' => 'sku-2'],
                ],
            ],
            $request->toArray()
        );
    }

    /**
     * @param array $override Top-level fields replaced in otherwise valid data.
     *
     * @dataProvider invalidRequestProvider
     */
    public function testRequestIsInvalid(array $override)
    {
        $request = new CreatePaymentRequest(array_replace($this->getValidRequestData(), $override));

        $this->assertFalse($request->isValid());
    }

    /**
     * @return array
     */
    public static function invalidRequestProvider()
    {
        return [
            'no cart' => [['cart' => null]],
            'empty cart' => [['cart' => []]],
            'no reference' => [['reference' => null]],
            'no billing address' => [['billing_address' => null]],
        ];
    }

    /**
     * @return array
     */
    private function getValidRequestData()
    {
        return [
            'channel' => ['name' => 'api', 'source' => 'php-sdk'],
            'reference' => 'order-1001',
            'purchase' => ['amount' => 150.5, 'currency' => 'EUR', 'delivery_fee' => 0.5],
            'customer' => ['type' => 'person', 'email' => 'buyer@example.com'],
            'billing_address' => [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'street' => 'Main Street 1',
                'zip' => '10115',
                'city' => 'Berlin',
                'country' => 'DE',
            ],
            'urls' => ['success' => 'https://shop.example/success'],
            'expires_at' => '2026-12-31T10:00:00+00:00',
            'cart' => [
                ['name' => 'Shirt', 'unit_price' => 100.0, 'quantity' => 1, 'total_amount' => 100.0,
                    'identifier' => 'sku-1'],
                ['name' => 'Socks', 'unit_price' => 25.0, 'quantity' => 2, 'total_amount' => 50.0,
                    'identifier' => 'sku-2'],
            ],
        ];
    }
}
