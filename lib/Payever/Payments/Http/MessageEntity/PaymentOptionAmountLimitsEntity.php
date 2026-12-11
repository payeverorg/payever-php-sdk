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
 * @method array getMin()
 * @method array getMax()
 */
class PaymentOptionAmountLimitsEntity extends MessageEntity
{
    public const UNDERSCORE_ON_SERIALIZATION = false;

    /** @var array $min */
    protected $min;

    /** @var array $max */
    protected $max;

    /**
     * Sets Min
     *
     * @param array|object $min
     *
     * @return $this
     */
    public function setMin($min): self
    {
        $this->min = (array)$min;

        return $this;
    }

    /**
     * Sets Max
     *
     * @param array|object $max
     *
     * @return $this
     */
    public function setMax($max): self
    {
        $this->max = (array)$max;

        return $this;
    }
}
