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
 * This class represents Edit Payment RequestInterface Entity
 *
 * @method float  getAmount()
 * @method $this  setAmount(float $amount)
 * @method string getReferenceExtra()
 * @method $this  setReferenceExtra(string $referenceExtra)
 * @method string getReferenceCustomer()
 * @method $this  setReferenceCustomer(string $referenceCustomer)
 */
class EditPaymentRequest extends RequestEntity
{
    /** @var float $amount */
    protected $amount;

    /** @var string $referenceExtra */
    protected $referenceExtra;

    /** @var string $referenceCustomer */
    protected $referenceCustomer;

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
