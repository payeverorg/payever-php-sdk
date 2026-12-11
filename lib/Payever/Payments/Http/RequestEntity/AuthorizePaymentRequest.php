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
 * This class represents Authorize RequestInterface Entity
 *
 * @method string         getCustomerId()
 * @method string         getInvoiceId()
 * @method \DateTime|null getInvoiceDate()
 * @method $this          setCustomerId(string $id)
 * @method $this          setInvoiceId(string $id)
 * @method $this          setInvoiceDate(\DateTimeInterface|string|null $invoiceDate)
 */
class AuthorizePaymentRequest extends RequestEntity
{
    /** @var string $customerId */
    protected $customerId;

    /** @var string $invoiceId */
    protected $invoiceId;

    /** @var \DateTime|null $invoiceDate */
    protected $invoiceDate;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'invoiceDate' => FieldType::DATETIME,
        ];
    }
}
