<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

use ReflectionClass;

/**
 * Base class for enums whose values are the class constants.
 */
abstract class EnumerableConstants
{
    /**
     * @return array
     */
    public static function enum(): array
    {
        $ref = new ReflectionClass(new static());

        return $ref->getConstants();
    }

    /**
     * @param mixed $value
     *
     * @return string|null
     */
    public static function constantNameByValue($value): ?string
    {
        foreach (self::enum() as $name => $val) {
            if ($val === $value) {
                return $name;
            }
        }

        return null;
    }

    /**
     * @param string $name
     *
     * @return mixed|null
     */
    public static function valueOf(string $name)
    {
        $enums = self::enum();

        return $enums[$name] ?? null;
    }
}
