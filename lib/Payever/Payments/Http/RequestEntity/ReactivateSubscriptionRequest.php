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

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents Reactivate Subscription Request Entity
 *
 * @method string getStartDate()
 * @method $this  setStartDate(string $startDate)
 */
class ReactivateSubscriptionRequest extends RequestEntity
{
    /**
     * ISO 8601 date of the next charge.
     *
     * @var string
     */
    protected $startDate;
}
