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
use Payever\Sdk\Core\Enum\FieldType;

/**
 * This class represents Payment Details Entity
 *
 * @method string                  getId()
 * @method float                   getDeliveryFee()
 * @method float                   getPaymentFee()
 * @method bool|null               getPrefilled()
 * @method string                  getSpecificStatus()
 * @method string                  getEmail()
 * @method bool|null               getStudent()
 * @method string                  getCreditType()
 * @method string                  getCampaignCode()
 * @method string                  getApplicationNumber()
 * @method float                   getMonthlyAmount()
 * @method int                     getCreditDurationInMonth()
 * @method CreditCalculationEntity|null getCreditCalculation()
 * @method string                  getDiscr()
 * @method bool|null               getAcceptTermsCreditEurope()
 * @method string                  getApplicationNo()
 * @method string                  getApplicationStatus()
 * @method string                  getBankDetailsSelection()
 * @method bool|null               getCreditAcceptsRequestsToCreditAgencies()
 * @method bool|null               getCreditConfirmsSelfInitiative()
 * @method string                  getCreditDueDate()
 * @method int                     getCreditDurationInMonths()
 * @method bool|null               getCreditProtectionInsurance()
 * @method bool|null               getEmploymentLimited()
 * @method string                  getFinanceId()
 * @method bool|null               getFreelancer()
 * @method float                   getInitialPayment()
 * @method \DateTime|null          getPersonalDateOfBirth()
 * @method bool|null               getPrevAddress()
 * @method bool|null               getPrevEmploymentDetails()
 * @method string                  getUniqueId()
 * @method string                  getUsageText()
 * @method \DateTime|null          getBirthday()
 * @method string                  getFrontendFinishUrl()
 * @method string                  getFrontendCancelUrl()
 * @method string                  getGetPaymentStatusUrl()
 * @method string                  getTransactionId()
 * @method string                  getRedirectUrl()
 * @method $this                   setId(string $id)
 * @method $this                   setDeliveryFee(float $deliveryFee)
 * @method $this                   setPaymentFee(float $paymentFee)
 * @method $this                   setPrefilled(bool $prefilled)
 * @method $this                   setSpecificStatus(string $specificStatus)
 * @method $this                   setEmail(string $email)
 * @method $this                   setStudent(bool $student)
 * @method $this                   setCreditType(string $creditType)
 * @method $this                   setCampaignCode(string $campaignCode)
 * @method $this                   setApplicationNumber(string $applicationNumber)
 * @method $this                   setMonthlyAmount(float $monthlyAmount)
 * @method $this                   setCreditDurationInMonth(int $creditDurationInMonth)
 * @method $this                   setDiscr(string $discr)
 * @method $this                   setAcceptTermsCreditEurope(bool $acceptTermsCreditEurope)
 * @method $this                   setApplicationNo(string $applicationNo)
 * @method $this                   setApplicationStatus(string $applicationStatus)
 * @method $this                   setBankDetailsSelection(string $bankDetailsSelection)
 * @method $this                   setCreditAcceptsRequestsToCreditAgencies(bool $creditAcceptsRequestsToCreditAgencies)
 * @method $this                   setCreditConfirmsSelfInitiative(bool $creditConfirmsSelfInitiative)
 * @method $this                   setCreditDueDate(string $creditDueDate)
 * @method $this                   setCreditDurationInMonths(int $creditDurationInMonths)
 * @method $this                   setCreditProtectionInsurance(bool $creditProtectionInsurance)
 * @method $this                   setEmploymentLimited(bool $employmentLimited)
 * @method $this                   setFinanceId(string $financeId)
 * @method $this                   setFreelancer(bool $freelancer)
 * @method $this                   setInitialPayment(float $initialPayment)
 * @method $this                   setPrevAddress(bool $prevAddress)
 * @method $this                   setPrevEmploymentDetails(bool $prevEmploymentDetails)
 * @method $this                   setUniqueId(string $uniqueId)
 * @method $this                   setUsageText(string $usageText)
 * @method $this                   setFrontendFinishUrl(string $frontendFinishUrl)
 * @method $this                   setFrontendCancelUrl(string $frontendCancelUrl)
 * @method $this                   setGetPaymentStatusUrl(string $getPaymentStatusUrl)
 * @method $this                   setTransactionId(string $transactionId)
 * @method $this                   setRedirectUrl(string $redirectUrl)
 * @method string                  getCardBrand()
 * @method string                  getSessionId()
 * @method string                  getAuthenticationId()
 * @method string                  getSubscriptionId()
 * @method string                  getCaptureId()
 * @method string                  getIsAutoCaptureStarted()
 * @method string                  getReuseToken()
 * @method $this                   setCardBrand(string $cardBrand)
 * @method $this                   setSessionId(string $sessionId)
 * @method $this                   setAuthenticationId(string $authenticationId)
 * @method $this                   setSubscriptionId(string $subscriptionId)
 * @method $this                   setCaptureId(string $captureId)
 * @method $this                   setIsAutoCaptureStarted(string $isAutoCaptureStarted)
 * @method $this                   setReuseToken(string $reuseToken)
 * @method $this                   setPersonalDateOfBirth(\DateTimeInterface|string|null $personalDateOfBirth)
 * @method $this                   setBirthday(\DateTimeInterface|string|null $birthday)
 * @method $this                   setCreditCalculation(CreditCalculationEntity|array|null $creditCalculation)
 *
 * @SuppressWarnings(PHPMD.LongVariable)
 * @SuppressWarnings(PHPMD.ShortVariable)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class PaymentDetailsEntity extends MessageEntity
{
    /** @var string $id */
    protected $id;

    /** @var float $deliveryFee */
    protected $deliveryFee;

    /** @var float $paymentFee */
    protected $paymentFee;

    /** @var bool $prefilled */
    protected $prefilled;

    /** @var string $specificStatus */
    protected $specificStatus;

    /** @var string $email */
    protected $email;

    /** @var bool $student */
    protected $student;

    /** @var string $creditType */
    protected $creditType;

    /** @var string $campaignCode */
    protected $campaignCode;

    /** @var string $applicationNumber */
    protected $applicationNumber;

    /** @var float $monthlyAmount */
    protected $monthlyAmount;

    /** @var int $creditDurationInMonth */
    protected $creditDurationInMonth;

    /** @var CreditCalculationEntity|null $creditCalculation */
    protected $creditCalculation;

    /** @var string $discr */
    protected $discr;

    /** @var bool $acceptTermsCreditEurope */
    protected $acceptTermsCreditEurope;

    /** @var string $applicationNo */
    protected $applicationNo;

    /** @var string $applicationStatus */
    protected $applicationStatus;

    /** @var string $bankDetailsSelection */
    protected $bankDetailsSelection;

    /** @var bool $creditAcceptsRequestsToCreditAgencies */
    protected $creditAcceptsRequestsToCreditAgencies;

    /** @var bool $creditConfirmsSelfInitiative */
    protected $creditConfirmsSelfInitiative;

    /** @var string $creditDueDate */
    protected $creditDueDate;

    /** @var int $creditDurationInMonths */
    protected $creditDurationInMonths;

    /** @var bool $creditProtectionInsurance */
    protected $creditProtectionInsurance;

    /** @var bool $employmentLimited */
    protected $employmentLimited;

    /** @var string $financeId */
    protected $financeId;

    /** @var bool $freelancer */
    protected $freelancer;

    /** @var float $initialPayment */
    protected $initialPayment;

    /** @var \DateTime|null $personalDateOfBirth */
    protected $personalDateOfBirth;

    /** @var bool $prevAddress */
    protected $prevAddress;

    /** @var bool $prevEmploymentDetails */
    protected $prevEmploymentDetails;

    /** @var string $uniqueId */
    protected $uniqueId;

    /** @var string $usageText */
    protected $usageText;

    /** @var \DateTime|null $birthday */
    protected $birthday;

    /** @var string $frontendFinishUrl */
    protected $frontendFinishUrl;

    /** @var string $frontendCancelUrl */
    protected $frontendCancelUrl;

    /** @var string $getPaymentStatusUrl */
    protected $getPaymentStatusUrl;

    /** @var string $transactionId */
    protected $transactionId;

    /** @var string $redirectUrl */
    protected $redirectUrl;

    /** @var string $cardBrand */
    protected $cardBrand;

    /** @var string $sessionId */
    protected $sessionId;

    /** @var string $authenticationId */
    protected $authenticationId;

    /** @var string $subscriptionId */
    protected $subscriptionId;

    /** @var string $captureId */
    protected $captureId;

    /** @var string $isAutoCaptureStarted */
    protected $isAutoCaptureStarted;

    /** @var string $reuseToken */
    protected $reuseToken;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'personalDateOfBirth' => FieldType::DATETIME,
            'birthday' => FieldType::DATETIME,
            'creditCalculation' => CreditCalculationEntity::class,
        ];
    }
}
