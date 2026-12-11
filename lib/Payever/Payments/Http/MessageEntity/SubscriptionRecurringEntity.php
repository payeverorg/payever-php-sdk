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
 * This class represents Subscription Recurring entity
 *
 * @method string getIntervalUnit()
 * @method int    getIntervalCount()
 * @method string getStartDate()
 * @method int    getTrialDays()
 * @method self   setIntervalUnit(string $intervalUnit)
 * @method self   setIntervalCount(int $intervalCount)
 * @method self   setStartDate(string $startDate)
 * @method self   setTrialDays(int $trialDays)
 */
class SubscriptionRecurringEntity extends MessageEntity
{
    /** @var string $intervalUnit */
    protected $intervalUnit;

    /** @var int $intervalCount */
    protected $intervalCount;

    /** @var string $startDate */
    protected $startDate;

    /** @var int $trialDays */
    protected $trialDays;
}
