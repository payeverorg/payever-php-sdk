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
 * This class represents Subscription Enum
 */
class SubscriptionEnum extends EnumerableConstants
{
    public const INTERVAL_UNIT_DAY = 'day';
    public const INTERVAL_UNIT_WEEK = 'week';
    public const INTERVAL_UNIT_MONTH = 'month';
    public const INTERVAL_UNIT_YEAR = 'year';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_CANCELED = 'canceled';

    public const MODE_RECURRING = 'recurring';

    public const COLLECTION_MANUAL = 'manual';
    public const COLLECTION_AUTOMATIC = 'automatic';
}
