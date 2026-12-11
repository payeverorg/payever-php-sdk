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
 * This class represents Company Search Identifier Entity
 *
 * @method string    getIdValue()
 * @method string    getIdTypeCode()
 * @method bool|null getIsPrincipal()
 * @method $this     setIdValue(string $value)
 * @method $this     setIdTypeCode(string $value)
 * @method $this     setIsPrincipal(bool $value)
 */
class CompanySearchIdentifierEntity extends MessageEntity
{
    /** @var string $idValue */
    protected $idValue;

    /** @var string $idTypeCode */
    protected $idTypeCode;

    /** @var bool $isPrincipal */
    protected $isPrincipal;
}
