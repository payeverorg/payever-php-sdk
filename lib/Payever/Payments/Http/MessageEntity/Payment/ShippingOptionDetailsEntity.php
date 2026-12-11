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
use Payever\Sdk\Core\Enum\FieldType;

/**
 * This class represents ShippingOptionDetails entity
 *
 * @method \DateTime|null       getTimeslot()
 * @method PickupLocationEntity getPickupLocation()
 * @method $this                setTimeslot(\DateTimeInterface|string|null $timeslot)
 * @method $this                setPickupLocation(PickupLocationEntity|array|\stdClass $pickupLocation)
 */
class ShippingOptionDetailsEntity extends MessageEntity
{
    /** @var \DateTime|null $timeslot */
    protected $timeslot;

    /** @var PickupLocationEntity $pickupLocation */
    protected $pickupLocation;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'timeslot' => FieldType::DATETIME,
            'pickupLocation' => PickupLocationEntity::class,
        ];
    }
}
