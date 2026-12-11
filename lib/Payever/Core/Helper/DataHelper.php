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

use DateTime;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents helper functions for data
 * The DataHelper class provides a function to create an entity instance from a given data
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class DataHelper
{
    /**
     * Make Entity Instance if possible.
     *
     * @param mixed  $data
     * @param string $className
     *
     * @return RequestEntity|object|null
     */
    public static function getEntityInstance($data, string $className)
    {
        if (!self::hasEntityData($data)) {
            return null;
        }

        if (is_a($data, $className)) {
            /** @var RequestEntity $data */
            return $data;
        }

        /** @var RequestEntity $data */
        $data = new $className($data);

        return $data;
    }

    /**
     * Makes a list of entity instances if possible. Items that cannot be made an entity are skipped.
     *
     * @param mixed  $data
     * @param string $className
     *
     * @return object[]|null Null for empty, invalid or non-list values, or when no item could be made an entity.
     */
    public static function getEntityList($data, string $className): ?array
    {
        if (!$data || !is_array($data)) {
            return null;
        }

        $list = [];
        foreach ($data as $item) {
            $entity = self::getEntityInstance($item, $className);
            if ($entity) {
                $list[] = $entity;
            }
        }

        return $list ?: null;
    }

    /**
     * Checks that the value is empty: null, '', an empty array or an empty object.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public static function isEmpty($value): bool
    {
        if ($value instanceof \stdClass) {
            return !get_object_vars($value);
        }

        return $value === null || $value === '' || $value === [];
    }

    /**
     * Converts a value to a date.
     *
     * @param \DateTimeInterface|string|null $value
     *
     * @return DateTime|null Null for empty or invalid values.
     *
     * @throws \Exception
     */
    public static function getDateTime($value): ?DateTime
    {
        if ($value instanceof DateTime) {
            return $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return new DateTime($value->format('Y-m-d H:i:s.u'), $value->getTimezone());
        }

        if (!is_string($value) || $value === '') {
            return null;
        }

        return date_create($value) ?: null;
    }

    /**
     * Checks that the data is a non-empty array or object, so an entity can be made from it.
     *
     * @param mixed $data
     *
     * @return bool False for empty values, scalars, lists and an empty JSON object.
     */
    private static function hasEntityData($data): bool
    {
        if (!$data || (!is_object($data) && !is_array($data))) {
            return false;
        }

        // A list is not a single object.
        if (is_array($data)) {
            return (bool) array_filter(array_keys($data), 'is_string');
        }

        return !($data instanceof \stdClass) || (bool) get_object_vars($data);
    }
}
