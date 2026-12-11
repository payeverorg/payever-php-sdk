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
 * This class represents Attributes Entity of Cart Item
 *
 * @method float            getWeight()
 * @method DimensionsEntity getDimensions()
 * @method $this            setWeight(float $value)
 * @method string           getGtin()
 * @method $this            setGtin(string $gtin)
 * @method $this            setDimensions(DimensionsEntity|array|\stdClass $dimensions)
 */
class AttributesEntity extends MessageEntity
{
    /** @var float $weight */
    protected $weight;

    /** @var DimensionsEntity $dimensions */
    protected $dimensions;

    /** @var string $gtin */
    protected $gtin;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'weight' => FieldType::FLOAT,
            'dimensions' => DimensionsEntity::class,
        ];
    }
}
