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

/**
 * This class represents Refund Payment items RequestInterface Entity
 *
 * @method float|null          getDeliveryFee()
 * @method $this               setDeliveryFee(float|int|string|null $deliveryFee)
 * @method PaymentItemEntity[] getPaymentItems()
 * @method $this               setPaymentItems(PaymentItemEntity[]|array|null $paymentItems)
 */
class RefundItemsPaymentRequest extends RequestEntity
{
    /** @var float $deliveryFee */
    protected $deliveryFee;

    /** @var PaymentItemEntity[] $paymentItems */
    protected $paymentItems;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'deliveryFee' => FieldType::FLOAT,
            'paymentItems' => [PaymentItemEntity::class],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function isValid(): bool
    {
        return parent::isValid() && ($this->paymentItems || $this->deliveryFee);
    }
}
