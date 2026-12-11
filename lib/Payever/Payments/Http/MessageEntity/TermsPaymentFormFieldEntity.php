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

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * This class represents Terms Payment Form Field Entity
 *
 * @method string    getFieldName()
 * @method string    getFieldText()
 * @method bool|null getRequired()
 * @method string    getType()
 * @method $this     setFieldName(string $fieldName)
 * @method $this     setFieldText(string $fieldText)
 * @method $this     setRequired(bool $required)
 * @method $this     setType(string $type)
 */
class TermsPaymentFormFieldEntity extends MessageEntity
{
    /** @var string $fieldName */
    protected $fieldName;

    /** @var string $fieldText */
    protected $fieldText;

    /** @var bool $required */
    protected $required;

    /** @var string $type */
    protected $type;
}
