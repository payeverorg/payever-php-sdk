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
 * This class represents Cart Item V3 Entity
 *
 * @method string                  getName()
 * @method float                   getUnitPrice()
 * @method float                   getTaxRate()
 * @method float                   getQuantity()
 * @method float                   getTotalAmount()
 * @method float                   getTotalTaxAmount()
 * @method string                  getDescription()
 * @method string                  getCategory()
 * @method string                  getImageUrl()
 * @method string                  getProductUrl()
 * @method string                  getSku()
 * @method string                  getIdentifier()
 * @method AttributesEntity        getAttributes()
 * @method string                  getBrand()
 * @method CartItemExtraDataEntity getExtraData()
 * @method $this                   setName(string $name)
 * @method $this                   setUnitPrice(float $price)
 * @method $this                   setTaxRate(float $taxRate)
 * @method $this                   setQuantity(float $quantity)
 * @method $this                   setTotalAmount(float $total)
 * @method $this                   setTotalTaxAmount(float $total)
 * @method $this                   setDescription(string $description)
 * @method $this                   setCategory(string $category)
 * @method $this                   setImageUrl(string $url)
 * @method $this                   setProductUrl(string $url)
 * @method $this                   setSku(string $sku)
 * @method $this                   setIdentifier(string $identifier)
 * @method $this                   setBrand(string $value)
 * @method $this                   setAttributes(AttributesEntity|array|\stdClass $attributes)
 * @method $this                   setExtraData(CartItemExtraDataEntity|array|\stdClass $extraData)
 */
class CartItemEntity extends MessageEntity
{
    /** @var string $name */
    protected $name;

    /** @var float $unitPrice */
    protected $unitPrice;

    /** @var float $taxRate */
    protected $taxRate;

    /** @var float $quantity */
    protected $quantity;

    /** @var float $totalAmount */
    protected $totalAmount;

    /** @var float $totalTaxAmount */
    protected $totalTaxAmount;

    /** @var string $description */
    protected $description;

    /** @var string $category */
    protected $category;

    /** @var string $imageUrl */
    protected $imageUrl;

    /** @var string $productUrl */
    protected $productUrl;

    /** @var string $sku */
    protected $sku;

    /** @var string $identifier */
    protected $identifier;

    /** @var AttributesEntity $attributes */
    protected $attributes;

    /** @var string $brand */
    protected $brand;

    /** @var CartItemExtraDataEntity $extraData */
    protected $extraData;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'identifier' => FieldType::STRING,
            'unitPrice' => FieldType::FLOAT,
            'taxRate' => FieldType::FLOAT,
            'quantity' => FieldType::FLOAT,
            'totalAmount' => FieldType::FLOAT,
            'totalTaxAmount' => FieldType::FLOAT,
            'attributes' => AttributesEntity::class,
            'extraData' => CartItemExtraDataEntity::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'name',
            'identifier',
            'unit_price',
            'quantity',
            'total_amount',
        ];
    }
}
