<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\ResponseEntity;

use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Call\SubscriptionCall;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\SubscriptionResult;

/**
 * This class represents Subscription Response Entity
 *
 * @method SubscriptionCall        getCall()
 * @method SubscriptionResult      getResult()
 * @method $this                   setCall(SubscriptionCall|array|object|null $call)
 * @method $this                   setResult(SubscriptionResult|array|object|null $result)
 */
class SubscriptionResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'call' => SubscriptionCall::class,
            'result' => SubscriptionResult::class,
        ]);
    }
}
