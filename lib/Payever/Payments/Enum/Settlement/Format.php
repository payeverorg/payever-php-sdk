<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Enum\Settlement;

use Payever\Sdk\Core\Base\EnumerableConstants;

class Format extends EnumerableConstants
{
    public const CSV = 'csv';
    public const XLSX = 'xlsx';
    public const PDF = 'pdf';
    public const JSON = 'json';
}
