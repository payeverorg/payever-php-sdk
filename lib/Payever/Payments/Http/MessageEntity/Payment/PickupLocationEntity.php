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

namespace Payever\Sdk\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * This class represents PickupLocation Entity
 *
 * @method string getId()
 * @method string getName()
 * @method string getAddress()
 * @method $this  setId(string $id)
 * @method $this  setName(string $name)
 * @method $this  setAddress(string $address)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class PickupLocationEntity extends MessageEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $name */
    protected $name;

    /** @var string $address */
    protected $address;
}
