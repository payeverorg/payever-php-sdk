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

namespace Payever\Sdk\Payments\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;

/**
 * This class represents Subscription Result Entity
 *
 * @method string                           getId()
 * @method string                           getBusinessId()
 * @method string                           getStatus()
 * @method string[]|null                    getPayments()
 * @method string                           getMode()
 * @method string                           getMandateId()
 * @method SubscriptionRecurringEntity      getRecurring()
 * @method string                           getCollection()
 * @method $this                            setId(string $id)
 * @method $this                            setBusinessId(string $businessId)
 * @method $this                            setStatus(string $status)
 * @method $this                            setMode(string $mode)
 * @method $this                            setMandateId(string $mandateId)
 * @method $this                            setCollection(string $collection)
 * @method $this                            setRecurring(SubscriptionRecurringEntity|array|object $recurring)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class SubscriptionResult extends ResultEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $businessId */
    protected $businessId;

    /** @var string $status */
    protected $status;

    /** @var string[]|null $payments */
    protected $payments;

    /** @var string $mode */
    protected $mode;

    /** @var string $mandateId */
    protected $mandateId;

    /** @var SubscriptionRecurringEntity $recurring */
    protected $recurring;

    /** @var string $collection */
    protected $collection;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'recurring' => SubscriptionRecurringEntity::class,
        ];
    }

    /**
     * Sets Payments
     *
     * @param string[]|null $payments
     *
     * @return $this
     */
    public function setPayments($payments): self
    {
        $this->payments = is_array($payments) ? array_values($payments) : null;

        return $this;
    }
}
