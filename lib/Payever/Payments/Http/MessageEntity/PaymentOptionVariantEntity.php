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
 * @method string                          getVariantId()
 * @method null|string                     getName()
 * @method bool|null                       getAcceptFee()
 * @method bool|null                       getShippingAddressAllowed()
 * @method bool|null                       getShippingAddressEquality()
 * @method PaymentOptionOptionsEntity|null getOptions()
 * @method $this                           setOptions(PaymentOptionOptionsEntity|array|object|null $options)
 *
 * @SuppressWarnings(PHPMD.LongVariable)
 */
class PaymentOptionVariantEntity extends MessageEntity
{
    /**
     * Variant UUID.
     *
     * @var string
     */
    protected $variantId;

    /**
     * Variant name.
     *
     * @var null|string
     */
    protected $name;

    /** @var bool $acceptFee */
    protected $acceptFee;

    /** @var bool $shippingAddressAllowed */
    protected $shippingAddressAllowed;

    /** @var bool $shippingAddressEquality */
    protected $shippingAddressEquality;

    /** @var PaymentOptionOptionsEntity|null $options */
    protected $options;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'options' => PaymentOptionOptionsEntity::class,
        ];
    }

    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->variantId;
    }
}
