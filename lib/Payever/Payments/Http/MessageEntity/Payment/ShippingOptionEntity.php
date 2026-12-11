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
 * This class represents Shipping Option entity
 *
 * @method string                      getName()
 * @method string                      getCarrier()
 * @method string                      getCategory()
 * @method float                       getPrice()
 * @method float                       getTaxRate()
 * @method float                       getTaxAmount()
 * @method ShippingOptionDetailsEntity getDetails()
 * @method $this                       setName(string $value)
 * @method $this                       setCarrier(string $value)
 * @method $this                       setCategory(string $value)
 * @method $this                       setPrice(float $value)
 * @method $this                       setTaxRate(float $value)
 * @method $this                       setTaxAmount(float $value)
 * @method $this                       setDetails(ShippingOptionDetailsEntity|array|\stdClass $details)
 */
class ShippingOptionEntity extends MessageEntity
{
    /** @var string $name */
    protected $name;

    /** @var string $carrier */
    protected $carrier;

    /** @var string $category */
    protected $category;

    /** @var float $price */
    protected $price;

    /** @var float $taxRate */
    protected $taxRate;

    /** @var float $taxAmount */
    protected $taxAmount;

    /** @var ShippingOptionDetailsEntity $details */
    protected $details;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'price' => FieldType::FLOAT,
            'taxRate' => FieldType::FLOAT,
            'taxAmount' => FieldType::FLOAT,
            'details' => ShippingOptionDetailsEntity::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'name',
            'price',
            'tax_rate',
            'tax_amount'
        ];
    }
}
