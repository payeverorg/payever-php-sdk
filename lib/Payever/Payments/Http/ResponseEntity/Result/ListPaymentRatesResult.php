<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentRatesSpecificDataEntity;

/**
 * This class represents List Payment Rates Result Entity
 *
 * @method float                          getAmount()
 * @method int                            getDuration()
 * @method float                          getMonthlyPayment()
 * @method float                          getLastMonthPayment()
 * @method float                          getTotalCreditCost()
 * @method float                          getInterest()
 * @method float                          getInterestRate()
 * @method float                          getAnnualPercentageRate()
 * @method PaymentRatesSpecificDataEntity getSpecificData()
 * @method string                         getCampaignCode()
 * @method float                          getCreditPurchase()
 * @method string                         getDescription()
 * @method float                          getEffectiveRate()
 * @method bool|null                      getIsFixedAmount()
 * @method bool|null                      getIsInterestFree()
 * @method float                          getMonthlyAmount()
 * @method string                         getTitle()
 * @method $this                          setAmount(float $amount)
 * @method $this                          setDuration(int $duration)
 * @method $this                          setMonthlyPayment(float $monthlyPayment)
 * @method $this                          setLastMonthPayment(float $lastMonthPayment)
 * @method $this                          setTotalCreditCost(float $totalCreditCost)
 * @method $this                          setInterest(float $interest)
 * @method $this                          setInterestRate(float $interestRate)
 * @method $this                          setAnnualPercentageRate(float $annualPercentageRate)
 * @method $this                          setCampaignCode(string $campaignCode)
 * @method $this                          setCreditPurchase(float $creditPurchase)
 * @method $this                          setDescription(string $description)
 * @method $this                          setEffectiveRate(float $effectiveRate)
 * @method $this                          setIsFixedAmount(bool $isFixedAmount)
 * @method $this                          setIsInterestFree(bool $isInterestFree)
 * @method $this                          setMonthlyAmount(float $monthlyAmount)
 * @method $this                          setTitle(string $title)
 * @method $this                          setSpecificData(PaymentRatesSpecificDataEntity|array $specificData)
 *
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class ListPaymentRatesResult extends ResultEntity
{
    /** @var float $amount */
    protected $amount;

    /** @var int $duration */
    protected $duration;

    /** @var float $monthlyPayment */
    protected $monthlyPayment;

    /** @var float $lastMonthPayment */
    protected $lastMonthPayment;

    /** @var float $totalCreditCost */
    protected $totalCreditCost;

    /** @var float $interest */
    protected $interest;

    /** @var float $interestRate */
    protected $interestRate;

    /** @var float $annualPercentageRate */
    protected $annualPercentageRate;

    /** @var PaymentRatesSpecificDataEntity $specificData */
    protected $specificData;

    /** @var string $campaignCode */
    protected $campaignCode;

    /** @var float $creditPurchase */
    protected $creditPurchase;

    /** @var string $description */
    protected $description;

    /** @var float $effectiveRate */
    protected $effectiveRate;

    /** @var bool $isFixedAmount */
    protected $isFixedAmount;

    /** @var bool $isInterestFree */
    protected $isInterestFree;

    /** @var float $monthlyAmount */
    protected $monthlyAmount;

    /** @var string $title */
    protected $title;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'specificData' => PaymentRatesSpecificDataEntity::class,
        ];
    }
}
