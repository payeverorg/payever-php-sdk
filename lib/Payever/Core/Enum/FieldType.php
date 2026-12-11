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

use LogicException;
use Payever\Sdk\Core\Base\EnumerableConstants;
use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Helper\DataHelper;

/**
 * Types of entity fields that magic setters convert, see MessageEntity::getFieldTypes() for how fields
 * are described.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class FieldType extends EnumerableConstants
{
    /** Entity of the field's 'class', null for empty or invalid values */
    public const ENTITY = 'entity';

    /** List of entities of the field's 'class', invalid items are skipped */
    public const ENTITY_LIST = 'entity_list';

    /** \DateTime, null for empty or invalid values */
    public const DATETIME = 'datetime';

    /** Boolean, accepts bools, 0, 1 and strings like "true", "no", "1" or "on", null for other values */
    public const BOOL = 'bool';

    /** Number, ints and floats stay as given, numeric strings become an int or float, null for other values */
    public const FLOAT = 'float';

    /** Integer, accepts whole numbers and numeric strings like "2" or "2.0", null for other values */
    public const INT = 'int';

    /** String, ints are cast to strings, null for other values */
    public const STRING = 'string';

    /** Base64 string, null for other values */
    public const BASE64 = 'base64';

    /**
     * Converts a value to the field's type; an empty or invalid value gives null, or [] for a list with that default
     *
     * @param mixed  $field Field description, see normalize().
     * @param mixed  $value
     * @param string $name  Field name for the error message, e.g. "Entity::$property".
     *
     * @return mixed
     *
     * @throws LogicException|\Exception
     */
    public static function convert($field, $value, string $name)
    {
        $field = self::normalize($field, $name);

        switch ($field['type']) {
            case self::ENTITY:
                $value = DataHelper::getEntityInstance($value, $field['class']);
                break;
            case self::ENTITY_LIST:
                $value = DataHelper::getEntityList($value, $field['class']);
                break;
            case self::DATETIME:
                $value = DataHelper::getDateTime($value);
                break;
            default:
                $value = self::convertScalar($field['type'], $value);
        }

        return $value ?? ($field['default'] ?? null);
    }

    /**
     * Returns the field's type, entity class and default value as an array
     *
     * @param mixed  $field
     * @param string $name  Field name for the error message, e.g. "Entity::$property".
     *
     * @return array
     *
     * @throws LogicException If the description is invalid.
     */
    public static function normalize($field, string $name): array
    {
        if (is_string($field)) {
            return self::normalizeString($field, $name);
        }

        if (is_array($field)) {
            return self::normalizeList($field, $name);
        }

        throw new LogicException(sprintf(
            'Field %s must be described by a FieldType constant, Entity::class or [Entity::class], %s given',
            $name,
            gettype($field)
        ));
    }

    /**
     * Returns whether the field is a bool, float, int, string or base64 one, where only null means no value
     *
     * @param mixed $field Field description from getFieldTypes().
     *
     * @return bool
     */
    public static function isScalar($field): bool
    {
        return in_array($field, [self::BOOL, self::FLOAT, self::INT, self::STRING, self::BASE64], true);
    }

    /**
     * Converts a value to a scalar type, null if the value has another type
     *
     * @param string $type
     * @param mixed  $value
     *
     * @return bool|float|int|string|null
     */
    private static function convertScalar(string $type, $value)
    {
        if ($type === self::BOOL) {
            return self::convertBool($value);
        }

        $number = is_string($value) ? trim($value) : $value;
        $isValid = [
            self::FLOAT => is_numeric($number),
            self::INT => is_numeric($number) && (float) $value == (int) $value,
            self::STRING => is_string($value) || is_int($value),
            self::BASE64 => is_string($value) && base64_decode($value, true) !== false,
        ];
        if (!$isValid[$type]) {
            return null;
        }

        // An int stays an int, e.g. a quantity of 1, a string becomes a number, e.g. "2" or "10.50"
        if ($type === self::FLOAT) {
            return self::convertNumber($value);
        }

        // Base64 stays a string, the other type names are settype() types
        settype($value, $type === self::BASE64 ? 'string' : $type);

        return $value;
    }

    /**
     * Converts a value to a boolean, null if it is not a recognised boolean value
     *
     * @param mixed $value
     *
     * @return bool|null
     */
    private static function convertBool($value): ?bool
    {
        // filter_var() reads a blank string as false, so it is rejected here
        $isBlank = is_string($value) && trim($value) === '';

        return is_scalar($value) && !$isBlank
            ? filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
            : null;
    }

    /**
     * Converts a numeric string to an int for whole numbers, e.g. "2", or to a float, e.g. "10.50"
     *
     * @param mixed $value
     *
     * @return int|float
     */
    private static function convertNumber($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $int = filter_var($value, FILTER_VALIDATE_INT);

        return $int !== false ? $int : (float) $value;
    }

    /**
     * Returns the description of a type constant or an entity class
     *
     * @param string $field
     * @param string $name
     *
     * @return array
     *
     * @throws LogicException If the string is neither a type without a class nor an entity class.
     */
    private static function normalizeString(string $field, string $name): array
    {
        // Checked first: 'datetime' is also a class name, as class names are case-insensitive
        if (in_array($field, [self::DATETIME, self::BOOL, self::FLOAT, self::INT, self::STRING, self::BASE64], true)) {
            return ['type' => $field];
        }

        if (in_array($field, self::enum(), true)) {
            throw new LogicException(sprintf(
                'Field %s has type "%s" without a class, use Entity::class or [Entity::class]',
                $name,
                $field
            ));
        }

        if (!is_subclass_of($field, MessageEntity::class)) {
            throw new LogicException(sprintf('Field %s has unknown type or entity class "%s"', $name, $field));
        }

        return ['type' => self::ENTITY, 'class' => $field];
    }

    /**
     * Returns the description of an entity list field
     *
     * @param array  $field
     * @param string $name
     *
     * @return array
     *
     * @throws LogicException If the array is not one of the two list forms
     */
    private static function normalizeList(array $field, string $name): array
    {
        $isList = array_keys($field) === [0] || (array_keys($field) === [0, 1] && $field[1] === []);
        if (!$isList || !is_string($field[0])) {
            throw new LogicException(sprintf(
                'Field %s must be described as [Entity::class] or [Entity::class, []], got %s',
                $name,
                json_encode($field)
            ));
        }

        if (!class_exists($field[0])) {
            throw new LogicException(sprintf('Field %s has unknown class "%s"', $name, $field[0]));
        }

        if (!is_subclass_of($field[0], MessageEntity::class)) {
            throw new LogicException(sprintf(
                'Field %s has class "%s" that is not a MessageEntity',
                $name,
                $field[0]
            ));
        }

        return [
            'type' => self::ENTITY_LIST,
            'class' => $field[0],
            'default' => count($field) === 2 ? [] : null,
        ];
    }
}
