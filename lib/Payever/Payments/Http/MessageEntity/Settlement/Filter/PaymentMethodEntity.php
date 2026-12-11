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

namespace Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter;

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * @method string getName()
 * @method self   setName(string $name)
 */
class PaymentMethodEntity extends MessageEntity
{
    /** @var string $name */
    protected $name;
}
