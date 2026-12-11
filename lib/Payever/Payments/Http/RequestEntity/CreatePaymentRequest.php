<?php

/**
 * PHP version 7.1 and later
 *
 * @category  RequestEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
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
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\UrlsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\VerifyEntity;

/**
 * This class represents Create Payment RequestInterface Entity
 *
 * @method ChannelEntity           getChannel()
 * @method PurchaseEntity          getPurchase()
 * @method CustomerEntity          getCustomer()
 * @method CompanyEntity           getCompany()
 * @method CustomerAddressEntity   getBillingAddress()
 * @method CustomerAddressEntity   getShippingAddress()
 * @method ShippingOptionEntity    getShippingOption()
 * @method CartItemEntity[]        getCart()
 * @method SplitItemEntity[]       getSplits()
 * @method UrlsEntity              getUrls()
 * @method OptionsEntity           getOptions()
 * @method VerifyEntity            getVerify()
 * @method SellerEntity            getSeller()
 * @method AttributesEntity        getAttributes()
 * @method string                  getReference()
 * @method string                  getReferenceExtra()
 * @method string|null             getVariantId()
 * @method SubscriptionEntity|null getSubscription()
 * @method string|null             getPaymentMethod()
 * @method array                   getPaymentMethods()
 * @method string|null             getPaymentIssuer()
 * @method string                  getLocale()
 * @method string                  getXFrameHost()
 * @method string                  getPluginVersion()
 * @method string                  getClientIp()
 * @method \DateTime|null          getExpiresAt()
 * @method PaymentDataEntity|null  getPaymentData()
 * @method $this                   setReference(string $id)
 * @method $this                   setReferenceExtra(string $id)
 * @method $this                   setVariantId(string|null $variantId)
 * @method $this                   setPaymentMethod(string $paymentMethod)
 * @method $this                   setPaymentMethods(array $paymentMethods)
 * @method $this                   setPaymentIssuer(string $paymentIssuer)
 * @method $this                   setLocale(string $locale)
 * @method $this                   setXFrameHost(string $host)
 * @method $this                   setPluginVersion(string $version)
 * @method $this                   setClientIp(string $ip)
 * @method $this                   setPurchase(PurchaseEntity|array|\stdClass $purchase)
 * @method $this                   setCustomer(CustomerEntity|array|\stdClass $customer)
 * @method $this                   setCompany(CompanyEntity|array|\stdClass $company)
 * @method $this                   setShippingOption(ShippingOptionEntity|array|\stdClass $shippingOption)
 * @method $this                   setCart(CartItemEntity[]|array $cart)
 * @method $this                   setSplits(SplitItemEntity[]|array $splits)
 * @method $this                   setShippingAddress(CustomerAddressEntity|array|\stdClass $shippingAddress)
 * @method $this                   setBillingAddress(CustomerAddressEntity|array|\stdClass $billingAddress)
 * @method $this                   setAttributes(AttributesEntity|array|\stdClass $attributes)
 * @method $this                   setUrls(UrlsEntity|array|\stdClass $urls)
 * @method $this                   setVerify(VerifyEntity|array|\stdClass $verify)
 * @method $this                   setSeller(SellerEntity|array|\stdClass $seller)
 * @method $this                   setOptions(OptionsEntity|array|\stdClass $options)
 * @method $this                   setPaymentData(PaymentDataEntity|array|\stdClass $paymentData)
 * @method $this                   setChannel(ChannelEntity|array|\stdClass $channel)
 * @method $this                   setExpiresAt(\DateTimeInterface|string|null $expiresAt)
 * @method $this                   setSubscription(SubscriptionEntity|array|\stdClass $subscription)
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class CreatePaymentRequest extends RequestEntity
{
    /** @var ChannelEntity $channel */
    protected $channel;

    /** @var string $locale */
    protected $locale;

    /** @var PurchaseEntity $purchase */
    protected $purchase;

    /** @var CustomerEntity $customer */
    protected $customer;

    /** @var CompanyEntity $company */
    protected $company;

    /** @var ShippingOptionEntity $shippingOption */
    protected $shippingOption;

    /** @var CustomerAddressEntity $shippingAddress */
    protected $shippingAddress;

    /** @var CustomerAddressEntity $billingAddress */
    protected $billingAddress;

    /** @var AttributesEntity $attributes */
    protected $attributes;

    /** @var UrlsEntity $urls */
    protected $urls;

    /** @var VerifyEntity $verify */
    protected $verify;

    /** @var SellerEntity $seller */
    protected $seller;

    /** @var OptionsEntity $options */
    protected $options;

    /** @var string $xFrameHost */
    protected $xFrameHost;

    /** @var string $pluginVersion */
    protected $pluginVersion;

    /** @var string $clientIp */
    protected $clientIp;

    /** @var \DateTime|null $expiresAt */
    protected $expiresAt;

    /** @var string $reference */
    protected $reference;

    /** @var string $referenceExtra */
    protected $referenceExtra;

    /** @var CartItemEntity[] $cart */
    protected $cart;

    /** @var SplitItemEntity[] $splits */
    protected $splits;

    /** @var PaymentDataEntity $paymentData */
    protected $paymentData;

    /** @var string|null $paymentMethod */
    protected $paymentMethod;

    /** @var string $paymentIssuer */
    protected $paymentIssuer;

    /** @var array $paymentMethods */
    protected $paymentMethods;

    /** @var string $variantId */
    protected $variantId;

    /** @var SubscriptionEntity $subscription */
    protected $subscription;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'purchase' => PurchaseEntity::class,
            'customer' => CustomerEntity::class,
            'company' => CompanyEntity::class,
            'shippingOption' => ShippingOptionEntity::class,
            'cart' => [CartItemEntity::class],
            'splits' => [SplitItemEntity::class],
            'shippingAddress' => CustomerAddressEntity::class,
            'billingAddress' => CustomerAddressEntity::class,
            'attributes' => AttributesEntity::class,
            'urls' => UrlsEntity::class,
            'verify' => VerifyEntity::class,
            'seller' => SellerEntity::class,
            'options' => OptionsEntity::class,
            'paymentData' => PaymentDataEntity::class,
            'channel' => ChannelEntity::class,
            'expiresAt' => FieldType::DATETIME,
            'subscription' => SubscriptionEntity::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'channel',
            'reference',
            'purchase',
            'customer',
            'billing_address',
            'urls',
            'cart',
        ];
    }
}
