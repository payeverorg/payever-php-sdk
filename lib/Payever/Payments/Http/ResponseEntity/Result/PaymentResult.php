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

namespace Payever\Sdk\Payments\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\ChannelSetEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentDetailsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\AddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemRetrieveEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionEntity;

/**
 * This class represents Payment Result Entity
 *
 * @method string                    getId()
 * @method string                    getStatus()
 * @method string                    getSpecificStatus()
 * @method string                    getMerchantName()
 * @method string                    getCustomerName()
 * @method string                    getCustomerEmail()
 * @method string                    getPaymentType()
 * @method string                    getPaymentIssuer()
 * @method \DateTime|null            getCreatedAt()
 * @method \DateTime|null            getUpdatedAt()
 * @method string                    getChannel()
 * @method string                    getChannelType()
 * @method string                    getChannelSource()
 * @method string                    getReference()
 * @method float                     getAmount()
 * @method float                     getTotal()
 * @method float                     getInitialTotal()
 * @method float                     getRemainingTotal()
 * @method string                    getCurrency()
 * @method float                     getDeliveryFee()
 * @method float                     getPaymentFee()
 * @method float                     getDownPayment()
 * @method AddressEntity             getAddress()
 * @method AddressEntity             getShippingAddress()
 * @method PaymentDetailsEntity      getPaymentDetails()
 * @method array                     getPaymentDetailsArray()
 * @method ShippingOptionEntity      getShippingOption()
 * @method CartItemRetrieveEntity[]  getItems()
 * @method \stdClass[]               getHistory()
 * @method $this                     setId(string $id)
 * @method $this                     setStatus(string $status)
 * @method $this                     setSpecificStatus(string $specificStatus)
 * @method $this                     setMerchantName(string $merchantName)
 * @method $this                     setCustomerName(string $customerName)
 * @method $this                     setCustomerEmail(string $customerEmail)
 * @method $this                     setPaymentType(string $paymentType)
 * @method $this                     setPaymentIssuer(string $paymentIssuer)
 * @method $this                     setChannel(string $channel)
 * @method $this                     setChannelType(string $channelType)
 * @method $this                     setChannelSource(string $channelSource)
 * @method $this                     setReference(string $reference)
 * @method $this                     setAmount(float $amount)
 * @method $this                     setTotal(float $total)
 * @method $this                     setInitialTotal(float $initialTotal)
 * @method $this                     setRemainingTotal(float $remainingTotal)
 * @method $this                     setCurrency(string $currency)
 * @method $this                     setDeliveryFee(float $deliveryFee)
 * @method $this                     setPaymentFee(float $paymentFee)
 * @method $this                     setDownPayment(float $downPayment)
 * @method $this                     setHistory(array $history)
 * @method ChannelSetEntity          getChannelSet()
 * @method string                    getColorState()
 * @method float                     getFee()
 * @method string                    getLastAction()
 * @method float                     getOtherFees()
 * @method float                     getPayeverCommission()
 * @method string                    getReferenceExtra()
 * @method $this                     setColorState(string $colorState)
 * @method $this                     setFee(float $fee)
 * @method $this                     setLastAction(string $lastAction)
 * @method $this                     setOtherFees(float $otherFees)
 * @method $this                     setPayeverCommission(float $payeverCommission)
 * @method $this                     setReferenceExtra(string $referenceExtra)
 * @method $this                     setChannelSet(ChannelSetEntity|array|object|null $channelSet)
 * @method $this                     setCreatedAt(\DateTimeInterface|string|null $createdAt)
 * @method $this                     setUpdatedAt(\DateTimeInterface|string|null $updatedAt)
 * @method $this                     setItems(CartItemRetrieveEntity[]|array|null $items)
 * @method $this                     setPaymentDetails(PaymentDetailsEntity|array|object|null $paymentDetails)
 * @method $this                     setAddress(AddressEntity|array|object|null $address)
 * @method $this                     setShippingAddress(AddressEntity|array|object|null $shippingAddress)
 * @method $this                     setShippingOption(ShippingOptionEntity|array|object|null $shippingOption)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class PaymentResult extends ResultEntity
{
    /** @var ChannelSetEntity|null $channelSet */
    protected $channelSet;

    /** @var string $colorState */
    protected $colorState;

    /** @var float $fee */
    protected $fee;

    /** @var string $lastAction */
    protected $lastAction;

    /** @var float $otherFees */
    protected $otherFees;

    /** @var float $payeverCommission */
    protected $payeverCommission;

    /** @var string $referenceExtra */
    protected $referenceExtra;

    /** @var string $id */
    protected $id;

    /** @var string $status */
    protected $status;

    /** @var string $specificStatus */
    protected $specificStatus;

    /** @var string $merchantName */
    protected $merchantName;

    /** @var string $customerName */
    protected $customerName;

    /** @var string $customerEmail */
    protected $customerEmail;

    /** @var string $paymentType */
    protected $paymentType;

    /** @var string $paymentIssuer */
    protected $paymentIssuer;

    /** @var \DateTime|null $createdAt */
    protected $createdAt;

    /** @var \DateTime|null $updatedAt */
    protected $updatedAt;

    /** @var string $channel */
    protected $channel;

    /** @var string $channelType */
    protected $channelType;

    /** @var string $channelSource */
    protected $channelSource;

    /** @var string $reference */
    protected $reference;

    /** @var float $amount */
    protected $amount;

    /** @var float $total */
    protected $total;

    /** @var float $initialTotal */
    protected $initialTotal;

    /** @var float $remainingTotal */
    protected $remainingTotal;

    /** @var string $currency */
    protected $currency;

    /** @var float $deliveryFee */
    protected $deliveryFee;

    /** @var float $paymentFee */
    protected $paymentFee;

    /** @var float $downPayment */
    protected $downPayment;

    /** @var PaymentDetailsEntity|null $paymentDetails */
    protected $paymentDetails;

    /** @var array $paymentDetailsArray */
    protected $paymentDetailsArray;

    /** @var AddressEntity|null $address */
    protected $address;

    /** @var AddressEntity|null $shippingAddress */
    protected $shippingAddress;

    /** @var ShippingOptionEntity|null $shippingOption */
    protected $shippingOption;

    /** @var CartItemRetrieveEntity[] $items */
    protected $items;

    /** @var \stdClass[]|array $history */
    protected $history;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'channelSet' => ChannelSetEntity::class,
            'createdAt' => FieldType::DATETIME,
            'updatedAt' => FieldType::DATETIME,
            'items' => [CartItemRetrieveEntity::class, []],
            'paymentDetails' => PaymentDetailsEntity::class,
            'address' => AddressEntity::class,
            'shippingAddress' => AddressEntity::class,
            'shippingOption' => ShippingOptionEntity::class,
        ];
    }

    /**
     * Sets Payment Details Array
     *
     * @param \stdClass|array $details
     *
     * @return $this
     */
    public function setPaymentDetailsArray($details): self
    {
        if ($details instanceof \stdClass) {
            $details = (array) $details;
        }

        $this->paymentDetailsArray = $details;

        return $this;
    }
}
