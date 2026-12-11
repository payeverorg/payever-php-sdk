<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\MessageEntity;

use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;

/**
 * @method string    getTransactionId()
 * @method string    getOrderId()
 * @method string    getInitiationDate()
 * @method string    getBusinessName()
 * @method string    getBusinessId()
 * @method string    getCustomerEmail()
 * @method string    getCustomerName()
 * @method string    getExecutionDate()
 * @method float|int getNetAmount()
 * @method float|int getPaymentFee()
 * @method float|int getTransactionFee()
 * @method string    getCurrency()
 * @method string    getBillingCountry()
 * @method string    getBillingCity()
 * @method string    getBillingStreet()
 * @method string    getShippingCountry()
 * @method string    getShippingCity()
 * @method string    getShippingStreet()
 * @method string    getPaymentMethod()
 * @method string    getPaymentIssuer()
 * @method string    getOperationType()
 * @method string    getSettlementStatus()
 * @method mixed     getOrderCustomer()
 * @method mixed     getOrderExtra()
 * @method self      setTransactionId(string $transactionId)
 * @method self      setOrderId(string $orderId)
 * @method self      setInitiationDate(string $initiationDate)
 * @method self      setBusinessName(string $businessName)
 * @method self      setBusinessId(string $businessId)
 * @method self      setCustomerEmail(string $customerEmail)
 * @method self      setCustomerName(string $customerName)
 * @method self      setExecutionDate(string $executionDate)
 * @method self      setNetAmount(float|int $netAmount)
 * @method self      setPaymentFee(float|int $paymentFee)
 * @method self      setTransactionFee(float|int $transactionFee)
 * @method self      setCurrency(string $currency)
 * @method self      setBillingCountry(string $billingCountry)
 * @method self      setBillingCity(string $billingCity)
 * @method self      setBillingStreet(string $billingStreet)
 * @method self      setShippingCountry(string $shippingCountry)
 * @method self      setShippingCity(string $shippingCity)
 * @method self      setShippingStreet(string $shippingStreet)
 * @method self      setPaymentMethod(string $paymentMethod)
 * @method self      setPaymentIssuer(string $paymentIssuer)
 * @method self      setOperationType(string $operationType)
 * @method self      setSettlementStatus(string $settlementStatus)
 * @method self      setOrderCustomer(mixed $orderCustomer)
 * @method self      setOrderExtra(mixed $orderExtra)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class RetrieveSettlementReportResultEntity extends ResultEntity
{
    /** @var string|null $transactionId */
    protected $transactionId;

    /** @var string|null $orderId */
    protected $orderId;

    /** @var mixed|null $orderCustomer */
    protected $orderCustomer;

    /** @var mixed|null $orderExtra */
    protected $orderExtra;

    /** @var string|null $initiationDate */
    protected $initiationDate;

    /** @var string|null $businessName */
    protected $businessName;

    /** @var string|null $businessId */
    protected $businessId;

    /** @var string|null $customerEmail */
    protected $customerEmail;

    /** @var string|null $customerName */
    protected $customerName;

    /** @var string|null $executionDate */
    protected $executionDate;

    /** @var float|int|null $netAmount */
    protected $netAmount;

    /** @var float|int|null $paymentFee */
    protected $paymentFee;

    /** @var float|int|null $transactionFee */
    protected $transactionFee;

    /** @var string|null $currency */
    protected $currency;

    /** @var string|null $billingCountry */
    protected $billingCountry;

    /** @var string|null $billingCity */
    protected $billingCity;

    /** @var string|null $billingStreet */
    protected $billingStreet;

    /** @var string|null $shippingCountry */
    protected $shippingCountry;

    /** @var string|null $shippingCity */
    protected $shippingCity;

    /** @var string|null $shippingStreet */
    protected $shippingStreet;

    /** @var string|null $paymentMethod */
    protected $paymentMethod;

    /** @var string|null $paymentIssuer */
    protected $paymentIssuer;

    /** @var string|null $operationType */
    protected $operationType;

    /** @var string|null $settlementStatus */
    protected $settlementStatus;
}
