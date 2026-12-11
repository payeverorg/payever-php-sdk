<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Action
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Action;

use Payever\Sdk\Core\Exception\PayeverException;

/**
 * This exception is thrown when a certain payment action is not allowed
 */
class ActionNotAllowedException extends \Exception implements PayeverException
{
}
