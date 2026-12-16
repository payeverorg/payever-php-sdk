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

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Enum\BusinessType;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentOptionOptionsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentOptionTranslationEntity;

/**
 * This class represents List Payment Options Result Entity
 *
 * @method string                           getId()
 * @method string                           getName()
 * @method float                            getFixedFee()
 * @method float                            getVariableFee()
 * @method bool|null                        getAcceptFee()
 * @method string                           getPaymentIssuer()
 * @method string                           getPaymentMethod()
 * @method bool|null                        getGroupByIssuer()
 * @method string                           getDescriptionOffer()
 * @method string                           getDescriptionFee()
 * @method bool|null                        getStatus()
 * @method bool|null                        getIsRedirectMethod()
 * @method bool|null                        getIsSubmitMethod()
 * @method bool|null                        getIsB2bMethod()
 * @method bool|null                        getIsEcoMethod()
 * @method bool|null                        getIsB2bSearch()
 * @method string|null                      getCustomerType()
 * @method string                           getBusinessType()
 * @method array                            getMerchantAllowedCountries()
 * @method string                           getInstructionText()
 * @method string                           getRelatedCountry()
 * @method string                           getRelatedCountryName()
 * @method string                           getThumbnail1()
 * @method string                           getThumbnail2()
 * @method string                           getThumbnail3()
 * @method PaymentOptionOptionsEntity       getOptions()
 * @method PaymentOptionTranslationEntity[] getTranslations()
 * @method bool|null                        getShippingAddressAllowed()
 * @method bool|null                        getShippingAddressEquality()
 * @method bool|null                        getRates()
 * @method bool|null                        getShareBagEnabled()
 * @method bool|null                        getOrganizationAllowed()
 * @method float                            getMax()
 * @method float                            getMin()
 * @method $this                            setId(string $id)
 * @method $this                            setName(string $name)
 * @method $this                            setFixedFee(float $fixedFee)
 * @method $this                            setVariableFee(float $variableFee)
 * @method $this                            setPaymentIssuer(string $paymentIssuer)
 * @method $this                            setPaymentMethod(string $paymentMethod)
 * @method $this                            setGroupByIssuer(bool $groupByIssuer)
 * @method $this                            setDescriptionOffer(string $descriptionOffer)
 * @method $this                            setDescriptionFee(string $descriptionFee)
 * @method $this                            setIsRedirectMethod(bool $isRedirectMethod)
 * @method $this                            setIsSubmitMethod(bool $value)
 * @method $this                            setIsB2bMethod(bool $value)
 * @method $this                            setIsEcoMethod(bool $isEcoMethod)
 * @method $this                            setIsB2bSearch(bool $isB2bSearch)
 * @method $this                            setCustomerType(string $customerType)
 * @method $this                            setBusinessType(string $businessType)
 * @method $this                            setMerchantAllowedCountries(array $merchantAllowedCountries)
 * @method $this                            setInstructionText(string $instructionText)
 * @method $this                            setRelatedCountry(string $relatedCountry)
 * @method $this                            setRelatedCountryName(string $relatedCountryName)
 * @method $this                            setThumbnail1(string $thumbnail1)
 * @method $this                            setThumbnail2(string $thumbnail2)
 * @method $this                            setThumbnail3(string $thumbnail3)
 * @method $this                            setRates(bool $rates)
 * @method $this                            setShareBagEnabled(bool $shareBagEnabled)
 * @method $this                            setOrganizationAllowed(bool $organizationAllowed)
 * @method $this                            setMax(float $max)
 * @method $this                            setMin(float $min)
 * @method $this                            setAcceptFee(bool|string $acceptFee)
 * @method $this                            setShippingAddressAllowed(bool|string $shippingAddressAllowed)
 * @method $this                            setShippingAddressEquality(bool|string $shippingAddressEquality)
 * @method $this                            setTranslations(PaymentOptionTranslationEntity[]|array|null $translations)
 * @method $this                            setOptions(PaymentOptionOptionsEntity|array|object|null $options)
 *
 * @SuppressWarnings(PHPMD.LongVariable)
 * @SuppressWarnings(PHPMD.ShortVariable)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class ListPaymentOptionsResult extends ResultEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $name */
    protected $name;

    /** @var float $fixedFee */
    protected $fixedFee;

    /** @var float $variableFee */
    protected $variableFee;

    /** @var bool $acceptFee */
    protected $acceptFee;

    /** @var string $paymentIssuer */
    protected $paymentIssuer;

    /** @var string $paymentMethod */
    protected $paymentMethod;

    /** @var bool $groupByIssuer */
    protected $groupByIssuer;

    /** @var string $descriptionOffer */
    protected $descriptionOffer;

    /** @var string $descriptionFee */
    protected $descriptionFee;

    /** @var bool $status */
    protected $status;

    /** @var bool $isRedirectMethod */
    protected $isRedirectMethod;

    /** @var bool $isSubmitMethod */
    protected $isSubmitMethod;

    /** @var bool $isB2bMethod */
    protected $isB2bMethod;

    /** @var bool $isEcoMethod */
    protected $isEcoMethod;

    /** @var bool|null $isB2bSearch */
    protected $isB2bSearch;

    /** @var string|null $customerType b2b or b2c, sent only for some methods */
    protected $customerType;

    /** @var string $businessType */
    protected $businessType;

    /** @var array $merchantAllowedCountries */
    protected $merchantAllowedCountries;

    /** @var string $instructionText */
    protected $instructionText;

    /** @var string $relatedCountry */
    protected $relatedCountry;

    /** @var string $relatedCountryName */
    protected $relatedCountryName;

    /** @var string $thumbnail1 */
    protected $thumbnail1;

    /** @var string $thumbnail2 */
    protected $thumbnail2;

    /** @var string $thumbnail3 */
    protected $thumbnail3;

    /** @var PaymentOptionOptionsEntity|null $options */
    protected $options;

    /** @var PaymentOptionTranslationEntity[] $translations */
    protected $translations;

    /** @var bool $shippingAddressAllowed */
    protected $shippingAddressAllowed;

    /** @var bool $shippingAddressEquality */
    protected $shippingAddressEquality;

    /** @var bool $rates */
    protected $rates;

    /** @var bool $shareBagEnabled */
    protected $shareBagEnabled;

    /** @var bool $organizationAllowed */
    protected $organizationAllowed;

    /** @var float $max */
    protected $max;

    /** @var float $min */
    protected $min;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'acceptFee' => FieldType::BOOL,
            'shippingAddressAllowed' => FieldType::BOOL,
            'shippingAddressEquality' => FieldType::BOOL,
            'translations' => [PaymentOptionTranslationEntity::class, []],
            'options' => PaymentOptionOptionsEntity::class,
        ];
    }

    /**
     * Sets Status
     *
     * @param string $status
     *
     * @return $this
     */
    public function setStatus($status): self
    {
        $this->status = $status == 'active';

        return $this;
    }

    /**
     * Is redirect method
     *
     * @return bool
     */
    public function isRedirectMethod(): bool
    {
        return (bool) $this->isRedirectMethod;
    }

    /**
     * Is submit method
     *
     * @return bool
     */
    public function isSubmitMethod(): bool
    {
        return (bool) $this->isSubmitMethod;
    }

    /**
     * Is B2B method
     *
     * @return bool
     */
    public function isB2BMethod(): bool
    {
        return (bool) $this->isB2bMethod;
    }

    /**
     * Is mixed business type
     *
     * @return bool
     */
    public function isMixedBusinessType(): bool
    {
        return (bool) ($this->getBusinessType() === BusinessType::MIXED);
    }

    /**
     * Is B2B business type
     *
     * @return bool
     */
    public function isB2BBusinessType(): bool
    {
        return (bool) ($this->getBusinessType() === BusinessType::B2B);
    }

    /**
     * Is B2C business type
     *
     * @return bool
     */
    public function isB2CBusinessType(): bool
    {
        return (bool) ($this->getBusinessType() === BusinessType::B2C);
    }
}
