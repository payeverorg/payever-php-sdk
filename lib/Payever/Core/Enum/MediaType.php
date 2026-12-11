<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Enum;

use Payever\Sdk\Core\Base\EnumerableConstants;

/**
 * Media types of request bodies
 */
class MediaType extends EnumerableConstants
{
    public const FORM_URLENCODED = 'application/x-www-form-urlencoded';
    public const JSON            = 'application/json';
    public const NDJSON          = 'application/x-ndjson';

    /**
     * Returns media types whose body is encoded as a whole instead of being sent as multipart/form-data
     *
     * @return string[]
     */
    public static function bodyEncoded(): array
    {
        return [self::FORM_URLENCODED, self::JSON, self::NDJSON];
    }
}
