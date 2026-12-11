<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;

/**
 * This class represents Get Currencies Result Entity
 *
 * @method string getName()
 * @method string getSymbol()
 * @method string getCode()
 * @method float  getRate()
 * @method $this  setName(string $name)
 * @method $this  setSymbol(string $symbol)
 * @method $this  setCode(string $code)
 * @method $this  setRate(float $rate)
 */
class GetCurrenciesResult extends ResultEntity
{
    /** @var string $name */
    protected $name;

    /** @var string $symbol */
    protected $symbol;

    /** @var string $code */
    protected $code;

    /** @var float $rate */
    protected $rate;
}
