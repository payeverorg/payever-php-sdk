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
 * This class represents Payment Option Options Entity
 *
 * @method array                           getCurrencies()
 * @method array                           getCountries()
 * @method array                           getActions()
 * @method $this                           setCurrencies(array $currencies)
 * @method $this                           setCountries(array $countries)
 * @method $this                           setActions(array $actions)
 * @method PaymentOptionAmountLimitsEntity|null getAmountLimits()
 * @method $this                           setAmountLimits(PaymentOptionAmountLimitsEntity|array $amountLimits)
 */
class PaymentOptionOptionsEntity extends MessageEntity
{
    /** @var array $currencies */
    protected $currencies;

    /** @var array $countries */
    protected $countries;

    /** @var array $actions */
    protected $actions;

    /** @var PaymentOptionAmountLimitsEntity|null $amountLimits */
    protected $amountLimits;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'amountLimits' => PaymentOptionAmountLimitsEntity::class,
        ];
    }
}
