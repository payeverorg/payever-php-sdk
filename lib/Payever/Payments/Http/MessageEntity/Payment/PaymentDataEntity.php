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

namespace Payever\Sdk\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Enum\FieldType;

/**
 * This class represents Payment Data Entity
 *
 * @method \DateTime|null getBirthdate()
 * @method bool|null      getConditionsAccepted()
 * @method string         getRiskSessionId()
 * @method string         getFrontendFinishUrl()
 * @method string         getFrontendCancelUrl()
 * @method bool|null      getForceRedirect()
 * @method string|null    getOrganizationName()
 * @method string|null    getStreetType()
 * @method string         getFloor()
 * @method string         getDoor()
 * @method string         getBlock()
 * @method $this          setConditionsAccepted(bool $conditionsAccepted)
 * @method $this          setRiskSessionId(string $riskSessionId)
 * @method $this          setFrontendFinishUrl(string $frontendFinishUrl)
 * @method $this          setFrontendCancelUrl(string $frontendCancelUrl)
 * @method $this          setForceRedirect(bool|null $forceRedirect)
 * @method $this          setOrganizationName(string|null $organizationName)
 * @method $this          setStreetType(string|null $streetType)
 * @method $this          setFloor(string $floor)
 * @method $this          setDoor(string $door)
 * @method $this          setBlock(string $block)
 * @method $this          setBirthdate(\DateTimeInterface|string|null $birthdate)
 *
 * @SuppressWarnings(PHPMD.CamelCasePropertyName)
 */
class PaymentDataEntity extends MessageEntity
{
    public const UNDERSCORE_ON_SERIALIZATION = false;

    /** @var \DateTime|null $birthdate */
    protected $birthdate;

    /** @var bool $conditionsAccepted */
    protected $conditionsAccepted;

    /** @var string $riskSessionId */
    protected $riskSessionId;

    /** @var string $frontendFinishUrl */
    protected $frontendFinishUrl;

    /** @var string $frontendCancelUrl */
    protected $frontendCancelUrl;

    /** @var bool $force_redirect */
    protected $force_redirect;

    /** @var string $organization_name */
    protected $organization_name;

    /** @var string $street_type */
    protected $street_type;

    /** @var string $floor */
    protected $floor;

    /** @var string $door */
    protected $door;

    /** @var string $block */
    protected $block;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'birthdate' => FieldType::DATETIME,
        ];
    }
}
