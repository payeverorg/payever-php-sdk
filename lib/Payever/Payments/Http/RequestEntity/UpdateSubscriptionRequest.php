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
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;

/**
 * This class represents Update Subscription Request Entity
 *
 * @method string                           getStatus()
 * @method string                           getMode()
 * @method string                           getMandateId()
 * @method string                           getCollection()
 * @method SubscriptionRecurringEntity|null getRecurring()
 * @method $this                            setStatus(string $status)
 * @method $this                            setMode(string $mode)
 * @method $this                            setMandateId(string $mandateId)
 * @method $this                            setCollection(string $collection)
 * @method $this                            setRecurring(SubscriptionRecurringEntity|array|null $recurring)
 */
class UpdateSubscriptionRequest extends RequestEntity
{
    /** @var string $status */
    protected $status;

    /** @var string $mode */
    protected $mode;

    /** @var string $mandateId */
    protected $mandateId;

    /** @var string $collection */
    protected $collection;

    /** @var SubscriptionRecurringEntity $recurring */
    protected $recurring;

    /** @var \stdClass|null $metadata */
    protected $metadata;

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
     * Sets Metadata: string keys and values, at most 20 keys.
     * Kept as an object so toArray() does not rename the keys and an empty list is sent as {}.
     *
     * @param array|object|null $metadata
     *
     * @return $this
     */
    public function setMetadata($metadata): self
    {
        if (is_object($metadata)) {
            $metadata = get_object_vars($metadata);
        }

        $this->metadata = is_array($metadata) ? (object) $metadata : null;

        return $this;
    }

    /**
     * Returns Metadata
     *
     * @return array|null
     */
    public function getMetadata(): ?array
    {
        return $this->metadata ? get_object_vars($this->metadata) : null;
    }
}
