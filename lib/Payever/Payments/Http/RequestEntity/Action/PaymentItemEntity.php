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

namespace Payever\Sdk\Payments\Http\RequestEntity\Action;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents Payment Item RequestInterface Entity
 *
 * @method string getName()
 * @method string getIdentifier()
 * @method float  getPrice()
 * @method float  getQuantity()
 * @method $this  setName(string $name)
 * @method $this  setIdentifier(string $identifier)
 * @method $this  setPrice(float $price)
 * @method $this  setQuantity(float $quantity)
 */
class PaymentItemEntity extends RequestEntity
{
    /** @var string $name */
    protected $name;

    /** @var string $identifier */
    protected $identifier;

    /** @var float $price */
    protected $price;

    /** @var float $quantity */
    protected $quantity;

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return ['identifier', 'quantity'];
    }

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'identifier' => FieldType::STRING,
            'price' => FieldType::FLOAT,
            'quantity' => FieldType::FLOAT,
        ];
    }
}
