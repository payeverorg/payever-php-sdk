<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Exception
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Exception;

/**
 * A downloaded file could not be written to its save path
 */
class FileException extends \RuntimeException implements PayeverException
{
}
