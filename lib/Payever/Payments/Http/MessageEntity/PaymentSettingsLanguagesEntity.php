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
 * This class represents Payment Settings Languages Entity
 *
 * @method bool|null getActive()
 * @method bool|null getIsDefault()
 * @method string    getCode()
 * @method string    getName()
 * @method bool|null getIsToggleButton()
 * @method bool|null getIsHovered()
 * @method $this     setActive(bool $active)
 * @method $this     setIsDefault(bool $isDefault)
 * @method $this     setCode(string $code)
 * @method $this     setName(string $name)
 * @method $this     setIsToggleButton(bool $isToggleButton)
 * @method $this     setIsHovered(bool $isHovered)
 */
class PaymentSettingsLanguagesEntity extends MessageEntity
{
    /** @var bool $active */
    protected $active;

    /** @var bool $isDefault */
    protected $isDefault;

    /** @var string $code */
    protected $code;

    /** @var string $name */
    protected $name;

    /** @var bool $isToggleButton */
    protected $isToggleButton;

    /** @var bool $isHovered */
    protected $isHovered;
}
