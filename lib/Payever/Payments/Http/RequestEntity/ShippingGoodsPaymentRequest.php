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
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\Action\ShippingDetailsEntity;

/**
 * This class represents Shipping Goods Payment RequestInterface Entity
 *
 * @method float                 getAmount()
 * @method $this                 setAmount(float $amount)
 * @method float|null            getDeliveryFee()
 * @method $this                 setDeliveryFee(float|int|string|null $deliveryFee)
 * @method string                getReason()
 * @method $this                 setReason(string $reason)
 * @method PaymentItemEntity[]   getPaymentItems()
 * @method ShippingDetailsEntity getShippingDetails()
 * @method string                getInvoiceId()
 * @method $this                 setInvoiceId(string $invoiceId)
 * @method string                getInvoiceUrl()
 * @method $this                 setInvoiceUrl(string $invoiceUrl)
 * @method string                getPoNumber()
 * @method $this                 setPoNumber(string $poNumber)
 * @method string                getReference()
 * @method $this                 setReference(string $reference)
 * @method $this                 setPaymentItems(PaymentItemEntity[]|array|null $paymentItems)
 * @method $this                 setShippingDetails(ShippingDetailsEntity|array|\stdClass $shippingDetails)
 */
class ShippingGoodsPaymentRequest extends RequestEntity
{
    /** @var string $reason */
    protected $reason;

    /** @var float $amount */
    protected $amount;

    /** @var float $deliveryFee */
    protected $deliveryFee;

    /** @var PaymentItemEntity[] $paymentItems */
    protected $paymentItems;

    /** @var ShippingDetailsEntity $shippingDetails */
    protected $shippingDetails;

    /** @var string $invoiceId */
    protected $invoiceId;

    /** @var string $invoiceUrl */
    protected $invoiceUrl;

    /** @var string $poNumber */
    protected $poNumber;

    /** @var string $reference */
    protected $reference;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'amount' => FieldType::FLOAT,
            'deliveryFee' => FieldType::FLOAT,
            'paymentItems' => [PaymentItemEntity::class],
            'shippingDetails' => ShippingDetailsEntity::class,
        ];
    }
}
