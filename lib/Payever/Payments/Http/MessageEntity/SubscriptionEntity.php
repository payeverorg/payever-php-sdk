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
 * This class represents Subscription entity
 *
 * @method string                      getMode()
 * @method string                      getCollection()
 * @method string                      getMandateId()
 * @method string                      getStatus()
 * @method SubscriptionRecurringEntity getRecurring()
 * @method string                      getEndDate()
 * @method self                        setMode(string $value)
 * @method self                        setCollection(string $value)
 * @method self                        setMandateId(string $value)
 * @method self                        setStatus(string $value)
 * @method self                        setEndDate(string $value)
 * @method $this                       setRecurring(SubscriptionRecurringEntity|array|\stdClass $recurring)
 */
class SubscriptionEntity extends MessageEntity
{
    /** @var string $mode */
    protected $mode;

    /** @var string $collection */
    protected $collection;

    /** @var string $mandateId */
    protected $mandateId;

    /** @var string $status */
    protected $status;

    /** @var SubscriptionRecurringEntity $recurring */
    protected $recurring;

    /** @var string $endDate */
    protected $endDate;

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
