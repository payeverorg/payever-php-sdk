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

namespace Payever\Sdk\Payments\Http\ResponseEntity\Call;

use Payever\Sdk\Core\Http\MessageEntity\CallEntity;

/**
 * This class represents List Payments Call Entity
 *
 * @method string     getCurrency()
 * @method string     getState()
 * @method int        getLimit()
 * @method $this      setCurrency(string $currency)
 * @method $this      setState(string $state)
 * @method $this      setLimit(int $limit)
 */
class ListPaymentsCall extends CallEntity
{
    /** @var string $currency */
    protected $currency;

    /** @var string $state */
    protected $state;

    /** @var int $limit */
    protected $limit;
}
