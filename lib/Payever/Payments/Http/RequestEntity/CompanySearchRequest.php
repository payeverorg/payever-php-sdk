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

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\SearchAddressEntity;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\SearchCompanyEntity;

/**
 * This class represents Company Search Entity
 *
 * @method SearchCompanyEntity getCompany()
 * @method SearchAddressEntity getAddress()
 * @method $this               setCompany(SearchCompanyEntity|array|\stdClass $company)
 * @method $this               setAddress(SearchAddressEntity|array|\stdClass $address)
 */
class CompanySearchRequest extends RequestEntity
{
    /** @var SearchCompanyEntity $company */
    protected $company;

    /** @var SearchAddressEntity $address */
    protected $address;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'company' => SearchCompanyEntity::class,
            'address' => SearchAddressEntity::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'company'
        ];
    }
}
