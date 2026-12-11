<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Enum;

use Payever\Sdk\Core\Base\EnumerableConstants;

/**
 * This class represents payever API Channel Type Sets
 */
class ChannelTypeSet extends EnumerableConstants
{
    public const CLICK_COLLECT   = 'click_collect';
    public const ECOMMERCE       = 'ecommerce';
    public const EMAIL           = 'email';
    public const EXTERNAL        = 'external';
    public const FINANCE_EXPRESS = 'finance_express';
    public const MESSENGER       = 'messenger';
    public const QR              = 'qr';
    public const SELF_CHECKOUT   = 'self_checkout';
    public const SMS             = 'sms';
    public const SOCIAL          = 'social';
    public const TERMINAL        = 'terminal';
}
