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

namespace Payever\Sdk\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents Claim Payment RequestInterface Entity
 *
 * @method bool|null getIsNonInclusive()
 * @method bool|null getIsLegal()
 * @method bool|null getIsDisputed()
 * @method bool|null getIsFraud()
 * @method bool|null getIsGuaranteeExisting()
 * @method string    getPolicyId()
 * @method string    getBusinessUnitCode()
 * @method string    getExtensionId()
 * @method $this     setIsNonInclusive(bool $isNonInclusive)
 * @method $this     setIsLegal(bool $isLegal)
 * @method $this     setIsFraud(bool $isFraud)
 * @method $this     setIsDisputed(bool $isDisputed)
 * @method $this     setIsGuaranteeExisting(bool $isGuaranteeExisting)
 * @method $this     setPolicyId(string $policyId)
 * @method $this     setBusinessUnitCode(string $businessUnitCode)
 * @method $this     setExtensionId(string $extensionId)
 */
class ClaimPaymentRequest extends RequestEntity
{
    public const UNDERSCORE_ON_SERIALIZATION = false;

    /** @var bool $isNonInclusive */
    protected $isNonInclusive;

    /** @var bool $isLegal */
    protected $isLegal;

    /** @var bool $isFraud */
    protected $isFraud;

    /** @var bool $isDisputed */
    protected $isDisputed;

    /** @var bool $isGuaranteeExisting */
    protected $isGuaranteeExisting;

    /** @var string $policyId */
    protected $policyId;

    /** @var string $businessUnitCode */
    protected $businessUnitCode;

    /** @var string $extensionId */
    protected $extensionId;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'isNonInclusive' => FieldType::BOOL,
            'isLegal' => FieldType::BOOL,
            'isFraud' => FieldType::BOOL,
            'isDisputed' => FieldType::BOOL,
            'isGuaranteeExisting' => FieldType::BOOL,
            'policyId' => FieldType::STRING,
            'businessUnitCode' => FieldType::STRING,
            'extensionId' => FieldType::STRING,
        ];
    }
}
