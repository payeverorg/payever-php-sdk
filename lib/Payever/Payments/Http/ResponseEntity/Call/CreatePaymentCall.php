<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\ResponseEntity\Call;

use Payever\Sdk\Core\Http\MessageEntity\CallEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;

/**
 * This class represents Create Payment Call Entity
 *
 * @method string|null       getPaymentMethod()
 * @method string            getPaymentIssuer()
 * @method string            getChannel()
 * @method float             getAmount()
 * @method float             getFee()
 * @method float             getDownPayment()
 * @method CartItemEntity[]  getCart()
 * @method string            getOrderId()
 * @method string            getCurrency()
 * @method string            getSalutation()
 * @method string            getFirstName()
 * @method string            getLastName()
 * @method string            getStreet()
 * @method string            getZip()
 * @method string            getCity()
 * @method string            getRegion()
 * @method string            getCountry()
 * @method string            getPhone()
 * @method string            getEmail()
 * @method string            getSuccessUrl()
 * @method string            getFailureUrl()
 * @method string            getCancelUrl()
 * @method string            getNoticeUrl()
 * @method string            getPendingUrl()
 * @method string            getXFrameHost()
 * @method PaymentDataEntity getPaymentData()
 * @method string            getClientIp()
 * @method string            getCustomerType()
 * @method string            getOrganizationName()
 * @method string            getApiVersion()
 * @method $this             setPaymentMethod(?string $paymentMethod)
 * @method $this             setPaymentIssuer(string $paymentIssuer)
 * @method $this             setChannel(string $channel)
 * @method $this             setAmount(float $amount)
 * @method $this             setFee(float $fee)
 * @method $this             setDownPayment(float $downPayment)
 * @method $this             setOrderId(string $orderId)
 * @method $this             setCurrency(string $currency)
 * @method $this             setSalutation(string $salutation)
 * @method $this             setFirstName(string $firstName)
 * @method $this             setLastName(string $lastName)
 * @method $this             setStreet(string $street)
 * @method $this             setZip(string $zip)
 * @method $this             setCity(string $city)
 * @method $this             setRegion(string $region)
 * @method $this             setCountry(string $country)
 * @method $this             setPhone(string $phone)
 * @method $this             setEmail(string $email)
 * @method $this             setSuccessUrl(string $successUrl)
 * @method $this             setFailureUrl(string $failureUrl)
 * @method $this             setCancelUrl(string $cancelUrl)
 * @method $this             setNoticeUrl(string $noticeUrl)
 * @method $this             setPendingUrl(string $pendingUrl)
 * @method $this             setXFrameHost(string $xFrameHost)
 * @method $this             setClientIp(string $clientIp)
 * @method $this             setCustomerType(string $customerType)
 * @method $this             setOrganizationName(string $organizationName)
 * @method $this             setApiVersion(string $apiVersion)
 * @method $this             setCart(CartItemEntity[]|array|null $cart)
 * @method $this             setPaymentData(PaymentDataEntity|array|\stdClass $paymentData)
 *
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class CreatePaymentCall extends CallEntity
{
    /** @var string|null $paymentMethod */
    protected $paymentMethod;

    /** @var string $paymentIssuer */
    protected $paymentIssuer;

    /** @var string $channel */
    protected $channel;

    /** @var float $amount */
    protected $amount;

    /** @var float $fee */
    protected $fee;

    /** @var float $downPayment */
    protected $downPayment;

    /** @var CartItemEntity[] $cart */
    protected $cart;

    /** @var string $orderId */
    protected $orderId;

    /** @var string $currency */
    protected $currency;

    /** @var string $salutation */
    protected $salutation;

    /** @var string $firstName */
    protected $firstName;

    /** @var string $lastName */
    protected $lastName;

    /** @var string $street */
    protected $street;

    /** @var string $zip */
    protected $zip;

    /** @var string $city */
    protected $city;

    /** @var string $region */
    protected $region;

    /** @var string $country */
    protected $country;

    /** @var string $phone */
    protected $phone;

    /** @var string $email */
    protected $email;

    /** @var string $successUrl */
    protected $successUrl;

    /** @var string $failureUrl */
    protected $failureUrl;

    /** @var string $cancelUrl */
    protected $cancelUrl;

    /** @var string $noticeUrl */
    protected $noticeUrl;

    /** @var string $pendingUrl */
    protected $pendingUrl;

    /** @var string $xFrameHost */
    protected $xFrameHost;

    /** @var PaymentDataEntity $paymentData */
    protected $paymentData;

    /** @var string $clientIp */
    protected $clientIp;

    /** @var string $customerType */
    protected $customerType;

    /** @var string $organizationName */
    protected $organizationName;

    /** @var string $apiVersion */
    protected $apiVersion;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'cart' => [CartItemEntity::class, []],
            'paymentData' => PaymentDataEntity::class,
        ]);
    }
}
