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

use BadMethodCallException;
use InvalidArgumentException;
use LogicException;
use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Helper\StringHelper;
use Payever\Sdk\Core\Validation\EntityValidator;
use UnexpectedValueException;

/**
 * Class implements and describes functions of Message Entity
 *
 * @SuppressWarnings(PHPMD.NumberOfChildren)
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
abstract class MessageEntity implements MessageEntityInterface
{
    /**
     * Whether entity fields must be underscored when converting to array/json
     */
    public const UNDERSCORE_ON_SERIALIZATION = true;

    /**
     * Whether magic getters return an empty entity instead of null for entity fields
     */
    public const EMPTY_ENTITY_ON_NULL = false;

    /**
     * {@inheritdoc}
     */
    public function __construct($data = null)
    {
        if ($data) {
            $this->load($data);
        }
    }

    /**
     * Set/Get attribute wrapper; a setter called without a value changes nothing.
     *
     * @param string $method
     * @param array  $args
     *
     * @return $this|mixed
     */
    public function __call(string $method, array $args)
    {
        $property = $this->resolveProperty(lcfirst(substr($method, 3)));

        switch (substr($method, 0, 3)) {
            case 'get':
                return $property !== null ? $this->getFieldValue($property) : null;
            case 'set':
                if (!$args) {
                    return $this;
                }
                if ($property !== null) {
                    $this->{$property} = $this->convertField($property, $args[0]);
                }

                return $this;
        }

        throw new BadMethodCallException(
            sprintf('Call to undefined method %s::%s()', static::class, $method)
        );
    }

    /**
     * Implements magic method __toString()
     *
     * @return string
     */
    public function __toString(): string
    {
        try {
            return $this->toString();
        } catch (UnexpectedValueException $exception) {
            return '';
        }
    }

    /**
     * {@inheritdoc}
     *
     * @throws InvalidArgumentException If the data is not an array or an object.
     */
    public function load($data): MessageEntityInterface
    {
        if (!is_array($data) && !is_object($data)) {
            throw new InvalidArgumentException(sprintf('Invalid data for %s', static::class));
        }

        foreach ($data as $key => $value) {
            $function = StringHelper::camelize('set_' . $key);

            $this->{$function}($value);
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     *
     * @throws UnexpectedValueException If the entity cannot be JSON-encoded.
     */
    public function toString(): string
    {
        return StringHelper::jsonEncode($this->toArray());
    }

    /**
     * {@inheritdoc}
     */
    public function toArray($object = null): array
    {
        $result = [];

        if ($object === null) {
            $object = get_object_vars($this);
        }

        foreach ($object as $property => $value) {
            if ($value === null) {
                continue;
            }

            if (static::UNDERSCORE_ON_SERIALIZATION && !is_int($property)) {
                $property = StringHelper::underscore($property);
            }

            $result[$property] = $this->serializeValue($value);
        }

        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function isEmpty(): bool
    {
        return !$this->toArray();
    }

    /**
     * {@inheritdoc}
     */
    public function isValid(): bool
    {
        return EntityValidator::isValid($this);
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [];
    }

    /**
     * Returns the types that magic setters convert property values to, see FieldType.
     * Explicit setters take priority; properties not listed here are stored as given.
     *
     * @return array<string, string|string[]> FieldType constant, Entity::class or [Entity::class]
     */
    protected function getFieldTypes(): array
    {
        return [];
    }

    /**
     * Converts a value set through a magic setter as getFieldTypes() describes.
     *
     * @param string $property
     * @param mixed  $value
     *
     * @return mixed
     *
     * @throws LogicException|\Exception If the field has an invalid description, see FieldType::normalize().
     */
    protected function convertField(string $property, $value)
    {
        $field = $this->getFieldTypes()[$property] ?? null;
        if ($field === null) {
            return $value;
        }

        return FieldType::convert($field, $value, static::class . '::$' . $property);
    }

    /**
     * Returns a property value for a magic getter; an unset entity field can return a new empty entity.
     *
     * @param string $property
     *
     * @return mixed
     */
    private function getFieldValue(string $property)
    {
        $value = $this->{$property};
        $field = $this->getFieldTypes()[$property] ?? null;
        if ($value !== null || $field === null || !static::EMPTY_ENTITY_ON_NULL) {
            return $value;
        }

        // Not stored, so toArray() and toString() stay unchanged
        $field = FieldType::normalize($field, static::class . '::$' . $property);

        return $field['type'] === FieldType::ENTITY ? new $field['class']() : null;
    }

    /**
     * Converts a property value for toArray(); keys of plain arrays are data, e.g. option names, so they stay as given.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    private function serializeValue($value)
    {
        if (is_array($value)) {
            $items = array_filter($value, function ($item) {
                return $item !== null;
            });

            return array_map(function ($item) {
                return $this->serializeValue($item);
            }, $items);
        }

        if ($value instanceof MessageEntity) {
            return $value->toArray();
        }

        if ($value instanceof \DateTime) {
            return $value->format(DATE_ATOM);
        }

        return $value;
    }

    /**
     * Returns the property behind a magic getter or setter. This is the camelCase name or, if properties keep
     * their JSON names (UNDERSCORE_ON_SERIALIZATION = false), the snake_case one.
     *
     * @param string $property The camelCase name from the method.
     *
     * @return string|null Null if the entity has no such property.
     */
    private function resolveProperty(string $property): ?string
    {
        if (property_exists($this, $property)) {
            return $property;
        }

        if (!static::UNDERSCORE_ON_SERIALIZATION) {
            $underscored = StringHelper::underscore($property);
            if (property_exists($this, $underscored)) {
                return $underscored;
            }
        }

        return null;
    }
}
