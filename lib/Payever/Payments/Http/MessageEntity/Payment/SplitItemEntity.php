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

/**
 * This class represents Split Item Entity
 *
 * @method string            getType()
 * @method string            getIdentifier()
 * @method string            getReference()
 * @method string            getDescription()
 * @method SplitAmountEntity getAmount()
 * @method $this             setType(string $value)
 * @method $this             setIdentifier(string $identifier)
 * @method $this             setReference(string $reference)
 * @method $this             setDescription(string $description)
 * @method $this             setAmount(SplitAmountEntity|array|\stdClass $amount)
 */
class SplitItemEntity extends MessageEntity
{
    /** @var string $type */
    protected $type;

    /** @var string $identifier */
    protected $identifier;

    /** @var string $reference */
    protected $reference;

    /** @var string $description */
    protected $description;

    /** @var SplitAmountEntity $amount */
    protected $amount;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'amount' => SplitAmountEntity::class,
        ];
    }
}
