<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Helper
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Helper;

use InvalidArgumentException;

/**
 * This class represents helper functions for building API URLs.
 */
class UrlHelper
{
    public const PLACEHOLDER_PATTERN = '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/';

    /**
     * Fills the placeholders of a sub-URL template in order with values encoded by rawurlencode(),
     * so a value cannot change the endpoint being called.
     *
     * @param string $format    Sub-URL template with {name} placeholders, e.g. 'api/payment/{paymentId}'.
     * @param mixed  ...$values Values for the placeholders, in placeholder order.
     *
     * @return string
     *
     * @throws InvalidArgumentException If the values do not match the placeholders or a value is invalid.
     */
    public static function buildPath(string $format, ...$values): string
    {
        preg_match_all(self::PLACEHOLDER_PATTERN, $format, $matches);
        if (count($matches[1]) !== count($values)) {
            throw new InvalidArgumentException(
                sprintf('"%s" expects %d value(s), got %d', $format, count($matches[1]), count($values))
            );
        }

        $index = 0;

        return preg_replace_callback(
            self::PLACEHOLDER_PATTERN,
            static function (array $match) use ($values, &$index): string {
                return self::encodeValue($match[1], $values[$index++]);
            },
            $format
        );
    }

    /**
     * @param string $name
     * @param mixed  $value
     *
     * @return string
     *
     * @throws InvalidArgumentException
     */
    private static function encodeValue(string $name, $value): string
    {
        if ($value !== null && !is_scalar($value)) {
            throw new InvalidArgumentException(sprintf('URL parameter %s must be a string', $name));
        }

        $value = (string) $value;
        if ($value === '') {
            throw new InvalidArgumentException(sprintf('URL parameter %s must not be empty', $name));
        }

        if ($value === '.' || $value === '..') {
            throw new InvalidArgumentException(sprintf('URL parameter %s is invalid: "%s"', $name, $value));
        }

        return rawurlencode($value);
    }
}
