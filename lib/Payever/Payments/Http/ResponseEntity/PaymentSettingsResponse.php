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

namespace Payever\Sdk\Payments\Http\ResponseEntity;

use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentSettingsAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentSettingsLanguagesEntity;

/**
 * This class represents Payment Settings ResponseInterface Entity
 *
 * @method string                           getName()
 * @method $this                            setName(string $name)
 * @method string                           getType()
 * @method $this                            setType(string $type)
 * @method bool|null                        getB2bSearch()
 * @method $this                            setB2bSearch(bool $b2bSearch)
 * @method PaymentSettingsLanguagesEntity[] getLanguages()
 * @method bool|null                        getTestingMode()
 * @method $this                            setTestingMode(bool $testingMode)
 * @method PaymentSettingsAddressEntity      getCompanyAddress()
 * @method $this                            setLanguages(PaymentSettingsLanguagesEntity[]|array|null $languages)
 * @method $this                            setCompanyAddress(PaymentSettingsAddressEntity|array $companyAddress)
 */
class PaymentSettingsResponse extends ResponseEntity
{
    /** @var string $name */
    protected $name;

    /** @var string $type */
    protected $type;

    /** @var bool $b2bSearch */
    protected $b2bSearch;

    /** @var PaymentSettingsLanguagesEntity[] $languages */
    protected $languages;

    /** @var bool $testingMode */
    protected $testingMode;

    /** @var PaymentSettingsAddressEntity|null $companyAddress */
    protected $companyAddress;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'languages' => [PaymentSettingsLanguagesEntity::class, []],
            'companyAddress' => PaymentSettingsAddressEntity::class,
        ]);
    }
}
