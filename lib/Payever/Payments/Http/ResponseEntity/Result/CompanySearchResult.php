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
use Payever\Sdk\Payments\Http\MessageEntity\CompanySearchAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\CompanySearchIdentifierEntity;

/**
 * This class represents CompanySearch Entity
 *
 * @method string                        getId()
 * @method string                        getName()
 * @method string                        getPhoneNumber()
 * @method string                        getLegalFormCode()
 * @method string                        getCompanyStatus()
 * @method string                        getVatId()
 * @method CompanySearchAddressEntity      getAddress()
 * @method CompanySearchIdentifierEntity      getCompanyIdentifier()
 * @method $this                         setId(string $value)
 * @method $this                         setName(string $value)
 * @method $this                         setPhoneNumber(string $value)
 * @method $this                         setLegalFormCode(string $value)
 * @method $this                         setCompanyStatus(string $value)
 * @method $this                         setVatId(string $value)
 * @method $this                         setAddress(CompanySearchAddressEntity|array|object|null $address)
 * @method $this                         setCompanyIdentifier(CompanySearchIdentifierEntity|array $companyIdentifier)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class CompanySearchResult extends ResultEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $name */
    protected $name;

    /** @var string $phoneNumber */
    protected $phoneNumber;

    /** @var string $legalFormCode */
    protected $legalFormCode;

    /** @var string $companyStatus */
    protected $companyStatus;

    /** @var CompanySearchAddressEntity|null $address */
    protected $address;

    /** @var CompanySearchIdentifierEntity|null $companyIdentifier */
    protected $companyIdentifier;

    /** @var string $vatId */
    protected $vatId;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'address' => CompanySearchAddressEntity::class,
            'companyIdentifier' => CompanySearchIdentifierEntity::class,
        ];
    }
}
