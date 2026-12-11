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
use Payever\Sdk\Payments\Http\MessageEntity\RiskPaymentProviderEntity;

/**
 * This class represents Risk Payment Result Entity
 *
 * @method string                         getRiskOrgId()
 * @method string                         getRiskSessionId()
 * @method RiskPaymentProviderEntity      getProvider()
 * @method $this                          setRiskOrgId(string $riskOrgId)
 * @method $this                          setRiskSessionId(string $riskSessionId)
 * @method $this                          setProvider(RiskPaymentProviderEntity|array|object|null $provider)
 */
class RiskPaymentResult extends ResultEntity
{
    /** @var string $riskOrgId */
    protected $riskOrgId;

    /** @var string $riskSessionId */
    protected $riskSessionId;

    /** @var RiskPaymentProviderEntity|null $provider */
    protected $provider;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'provider' => RiskPaymentProviderEntity::class,
        ];
    }
}
