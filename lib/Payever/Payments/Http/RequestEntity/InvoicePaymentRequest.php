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

/**
 * This class represents Invoice Payment RequestInterface Entity
 *
 * @method float getAmount()
 * @method $this setAmount(float $amount)
 */
class InvoicePaymentRequest extends RequestEntity
{
    /** @var float $amount */
    protected $amount;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'amount' => FieldType::FLOAT,
        ];
    }
}
