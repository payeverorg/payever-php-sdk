<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Validation
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Validation;

use LogicException;
use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Helper\StringHelper;

/**
 * Checks required fields of an entity and its child entities
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class EntityValidator
{
    /**
     * Returns whether the entity has all required fields and its child entities are valid.
     *
     * @param MessageEntity $entity
     *
     * @return bool
     *
     * @throws LogicException If a required field has no property.
     */
    public static function isValid(MessageEntity $entity): bool
    {
        $properties = self::getProperties($entity);
        if (self::getOwnMissingFields($entity, $properties)) {
            return false;
        }

        foreach (self::getChildEntities($entity, $properties) as $child) {
            // The child's own isValid() so that its extra rules apply
            if (!$child->isValid()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Returns the required fields that are not set or are '', also in child entities, e.g. "purchase.currency".
     *
     * @param MessageEntity $entity
     *
     * @return string[]
     *
     * @throws LogicException If a required field has no property.
     */
    public static function getMissingFields(MessageEntity $entity): array
    {
        $properties = self::getProperties($entity);
        $missing = self::getOwnMissingFields($entity, $properties);
        foreach (self::getChildEntities($entity, $properties) as $path => $child) {
            foreach (self::getMissingFields($child) as $field) {
                $missing[] = $path . '.' . $field;
            }
        }

        return $missing;
    }

    /**
     * Returns the entity's own required fields that are not set or are ''.
     *
     * @param MessageEntity $entity
     * @param array         $properties Property values by name.
     *
     * @return string[]
     *
     * @throws LogicException If a required field has no property.
     */
    private static function getOwnMissingFields(MessageEntity $entity, array $properties): array
    {
        $missing = [];
        foreach ($entity->getRequiredFields() as $field) {
            // The field as written, e.g. "address_line2", or its camelCase property
            $property = array_key_exists($field, $properties) ? $field : StringHelper::camelize($field);
            if (!array_key_exists($property, $properties)) {
                throw new LogicException(sprintf('Required field %s::$%s has no property', get_class($entity), $field));
            }

            if ($properties[$property] === null || $properties[$property] === '') {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    /**
     * Returns the entities in the entity's properties, keyed by their path in the API, e.g. "cart.0".
     *
     * @param MessageEntity $entity
     * @param array         $properties Property values by name.
     *
     * @return array<string, MessageEntity>
     */
    private static function getChildEntities(MessageEntity $entity, array $properties): array
    {
        $children = [];
        foreach ($properties as $property => $value) {
            $name = $entity::UNDERSCORE_ON_SERIALIZATION ? StringHelper::underscore($property) : $property;
            if ($value instanceof MessageEntity) {
                $children[$name] = $value;
                continue;
            }

            foreach (is_array($value) ? $value : [] as $key => $item) {
                if ($item instanceof MessageEntity) {
                    $children[$name . '.' . $key] = $item;
                }
            }
        }

        return $children;
    }

    /**
     * Returns the values of the entity's properties by name.
     *
     * @param MessageEntity $entity
     *
     * @return array<string, mixed>
     *
     * @SuppressWarnings(PHPMD.UndefinedVariable)
     */
    private static function getProperties(MessageEntity $entity): array
    {
        // Runs in the entity's scope, so protected properties are read without reflection
        return (function () {
            return get_object_vars($this);
        })->call($entity);
    }
}
