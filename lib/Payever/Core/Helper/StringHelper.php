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

use UnexpectedValueException;

/**
 * This class represents helper functions for strings
 * StringHelper provides methods for string formatting
 */
class StringHelper
{
    /**
     * Converts field names for setters and getters
     *
     * @param string|null $name
     *
     * @return string
     */
    public static function underscore(?string $name): string
    {
        return strtolower(preg_replace('/(.)([A-Z0-9])/', "$1_$2", (string) $name));
    }

    /**
     * Will capitalize word's first letters and convert separators if needed
     *
     * @param string|null $name
     * @param bool        $firstLetter
     *
     * @return string
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public static function camelize(?string $name, bool $firstLetter = false): string
    {
        $string = str_replace(' ', '', ucwords(str_replace('_', ' ', (string) $name)));

        if (!$firstLetter) {
            $string = lcfirst($string);
        }

        return $string;
    }

    /**
     * Returns decoded JSON
     *
     * @see json_decode()
     *
     * @param array|object|\stdClass|string $object
     * @param bool|null                     $associative
     * @param int                           $depth [optional]
     * @param int                           $flags [optional]
     *
     * @return bool|mixed
     *
     * @throws UnexpectedValueException
     */
    public static function jsonDecode($object, ?bool $associative = null, int $depth = 512, int $flags = 0)
    {
        if (!is_string($object)) {
            return $object;
        }

        $result = json_decode($object, $associative, $depth, $flags);
        $lastError = json_last_error();
        if ($lastError !== JSON_ERROR_NONE) {
            $errorMessage = json_last_error_msg();

            throw new UnexpectedValueException(
                'JSON Decode Error: ' . $errorMessage,
                $lastError
            );
        }

        return $result;
    }

    /**
     * Returns the JSON-encoded value. Throws an exception instead of returning false on failure.
     *
     * @see json_encode()
     *
     * @param mixed $value
     * @param int   $flags [optional]
     * @param int   $depth [optional]
     *
     * @return string
     *
     * @throws UnexpectedValueException If the value cannot be encoded, e.g. on malformed UTF-8 or exceeded depth.
     */
    public static function jsonEncode($value, int $flags = 0, int $depth = 512): string
    {
        $result = json_encode($value, $flags, $depth);
        if ($result === false) {
            $lastError = json_last_error();

            throw new UnexpectedValueException(
                'JSON Encode Error: ' . json_last_error_msg(),
                $lastError
            );
        }

        return $result;
    }

    /**
     * Generates a random string, using a cryptographically secure pseudo-random number generator.
     *
     * @param int $length
     *
     * @return string
     *
     * @throws \Exception when CSPRNG source failed to provide random bytes
     */
    public static function generateRandom(int $length = 64): string
    {
        $binaryString = random_bytes($length);

        return substr(bin2hex($binaryString), 0, $length);
    }
}
