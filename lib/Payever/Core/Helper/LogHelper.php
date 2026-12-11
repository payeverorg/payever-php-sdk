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

/**
 * Masks client secrets, OAuth tokens and authorization headers before logging. Everything else is kept.
 */
final class LogHelper
{
    public const MASK = '*******';

    /** Keys whose values are masked, compared in lowercase. */
    public const SENSITIVE_KEYS = [
        'access_token',
        'authorization',
        'client_secret',
        'refresh_token',
        'reuse_token',
        'token',
    ];

    /** Patterns of sensitive values inside strings, e.g. URLs, response bodies and header lines. */
    public const STRING_PATTERNS = [
        '/([?&](?:token|access_token|refresh_token|reuse_token|client_secret)=)[^&\s"\']+/i',
        '/("(?:token|access_token|refresh_token|reuse_token|client_secret)"\s*:\s*")[^"]+/i',
        '/(Bearer\s+)[A-Za-z0-9._~+\/=-]+/i',
    ];

    /**
     * Masks sensitive values at any depth, i.e. values of sensitive keys and sensitive parts of strings.
     *
     * @param mixed           $value
     * @param string|int|null $key   Key of the value in its parent array.
     *
     * @return mixed
     */
    public static function mask($value, $key = null)
    {
        if (null !== $value && is_string($key) && self::isSensitiveKey($key)) {
            return self::MASK;
        }

        if (is_array($value)) {
            foreach ($value as $itemKey => $item) {
                $value[$itemKey] = self::mask($item, $itemKey);
            }

            return $value;
        }

        if (!is_string($value) || '' === $value) {
            return $value;
        }

        $masked = preg_replace(self::STRING_PATTERNS, '$1' . self::MASK, $value);

        // On a PCRE error the original string is never returned, because it may contain a token.
        return null === $masked ? self::MASK . ' (' . strlen($value) . ' bytes)' : $masked;
    }

    /**
     * Returns the trace in the format of Exception::getTraceAsString(), but without call arguments,
     * which can contain client secrets or tokens.
     *
     * @param \Throwable $exception
     *
     * @return string
     */
    public static function traceWithoutArguments(\Throwable $exception): string
    {
        $lines = [];
        foreach ($exception->getTrace() as $index => $frame) {
            $lines[] = sprintf(
                '#%d %s: %s%s%s()',
                $index,
                isset($frame['file']) ? $frame['file'] . '(' . ($frame['line'] ?? 0) . ')' : '[internal function]',
                $frame['class'] ?? '',
                $frame['type'] ?? '',
                $frame['function'] ?? ''
            );
        }
        $lines[] = '#' . count($lines) . ' {main}';

        return implode("\n", $lines);
    }

    /**
     * @param string $key
     *
     * @return bool
     */
    private static function isSensitiveKey(string $key): bool
    {
        return in_array(strtolower($key), self::SENSITIVE_KEYS, true);
    }
}
