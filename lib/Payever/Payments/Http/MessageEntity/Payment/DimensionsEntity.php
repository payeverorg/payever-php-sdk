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
 * This class represents Dimensions Entity of Attributes
 *
 * @method float getHeight()
 * @method float getWidth()
 * @method float getLength()
 * @method $this setHeight(float $value)
 * @method $this setWidth(float $value)
 * @method $this setLength(float $value)
 */
class DimensionsEntity extends MessageEntity
{
    /** @var float $height */
    protected $height;

    /** @var float $width */
    protected $width;

    /** @var float $length */
    protected $length;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'height' => FieldType::FLOAT,
            'width' => FieldType::FLOAT,
            'length' => FieldType::FLOAT,
        ];
    }
}
