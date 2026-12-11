<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\MessageEntity;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Core\Helper\DataHelper;

/**
 * This class represents Request Entity
 *
 * @SuppressWarnings(PHPMD.NumberOfChildren)
 */
class RequestEntity extends MessageEntity
{
    /**
     * {@inheritdoc}
     *
     * @throws ValidationException If a typed value can't be converted, or a list loses items.
     */
    protected function convertField(string $property, $value)
    {
        $result = parent::convertField($property, $value);

        $field = $this->getFieldTypes()[$property] ?? null;
        if ($field !== null && $this->hasLostData($field, $value, $result)) {
            throw new ValidationException(sprintf('Invalid value for %s::$%s', static::class, $property));
        }

        return $result;
    }

    /**
     * Checks if a given value was lost in conversion: rejected as a whole, or some of its list items were skipped.
     *
     * @param string|array $field
     * @param mixed        $value
     * @param mixed        $result
     *
     * @return bool
     */
    private function hasLostData($field, $value, $result): bool
    {
        if (!$this->hasValue($field, $value)) {
            return false;
        }

        // The value could not be converted: null, or [] for a list with a [] default
        if ($result === null || $result === []) {
            return true;
        }

        // Some list items could not be converted and were skipped
        return is_array($result) && count($result) < $this->countItems($value);
    }

    /**
     * Checks if a value was given. For scalar types only null means no value, so '' is kept as a value.
     *
     * @param string|array $field
     * @param mixed        $value
     *
     * @return bool
     *
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    private function hasValue($field, $value): bool
    {
        return FieldType::isScalar($field) ? $value !== null : !DataHelper::isEmpty($value);
    }

    /**
     * Returns the number of items given for a list field, without null items. 0 if they can't be counted.
     *
     * @param mixed $value
     *
     * @return int
     */
    private function countItems($value): int
    {
        return is_array($value) ? count(array_filter($value, function ($item) {
            return $item !== null;
        })) : 0;
    }
}
