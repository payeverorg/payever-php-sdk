<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Enum;

use Payever\Sdk\Core\Base\EnumerableConstants;

/**
 * List of Statuses
 */
class Status extends EnumerableConstants
{
    public const STATUS_NEW        = 'STATUS_NEW';
    public const STATUS_IN_PROCESS = 'STATUS_IN_PROCESS';
    public const STATUS_ACCEPTED   = 'STATUS_ACCEPTED';
    public const STATUS_PAID       = 'STATUS_PAID';
    public const STATUS_DECLINED   = 'STATUS_DECLINED';
    public const STATUS_REFUNDED   = 'STATUS_REFUNDED';
    public const STATUS_FAILED     = 'STATUS_FAILED';
    public const STATUS_CANCELLED  = 'STATUS_CANCELLED';
}
