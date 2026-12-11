<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Helper\StringHelper;
use PHPUnit\Framework\TestCase;

abstract class AbstractMessageEntityTestCase extends TestCase
{
    const DEFAULT_STUB_DATE = '2018-08-13T16:46:45+02:00';

    /** @var array */
    protected static $scheme = array();

    /**
     * What toArray() must return after the scheme is loaded, i.e. the data sent to the API. Null skips the check.
     *
     * @var array|null
     */
    protected static $payload = null;

    /**
     * @return MessageEntity
     */
    abstract public function getEntity();

    /**
     * @return MessageEntity
     */
    public function testEntity()
    {
        $entity = $this->getEntity();

        $this->assertEntityScheme($entity);

        $this->assertEntityValid($entity);

        if (null !== static::$payload) {
            $this->assertSame(static::$payload, $entity->toArray());
        }

        return $entity;
    }

    /**
     * @return array
     */
    public static function getScheme()
    {
        return static::$scheme;
    }

    /**
     * @param MessageEntity $entity
     *
     * @param bool $autoload
     */
    protected function assertEntityScheme(MessageEntity $entity, $autoload = true)
    {
        $scheme = static::getScheme();

        if ($autoload) {
            $entity->load($scheme);
        }

        $this->compareFields($entity, $scheme);
    }

    protected function assertEntityValid(MessageEntity $entity)
    {
        $this->assertTrue($entity->isValid());
    }

    /**
     * @param MessageEntity $entity
     *
     * @param array $fields
     */
    protected function compareFields(MessageEntity $entity, array $fields)
    {
        foreach ($fields as $key => $expectedValue) {
            // Read the stored value, as getters may add fallbacks. An undeclared property reads as null.
            $property = StringHelper::camelize($key);
            if (!property_exists($entity, $property)) {
                $property = StringHelper::underscore($key);
            }
            $realValue = null;
            $declaredClass = null;
            $declaredList = false;
            if (property_exists($entity, $property)) {
                $reflection = new \ReflectionProperty($entity, $property);
                $reflection->setAccessible(true);
                $realValue = $reflection->getValue($entity);
                list($declaredClass, $declaredList) = $this->getDeclaredClass($reflection);
            }

            // A setter that converts the value must store the declared object, not the raw input.
            if ($declaredClass && null !== $expectedValue && !$declaredList) {
                $this->assertInstanceOf($declaredClass, $realValue, $key);
            }

            if ($realValue instanceof MessageEntity) {
                $this->compareFields($realValue, $expectedValue);
                continue;
            }

            if ($realValue instanceof \DateTime && is_string($expectedValue)) {
                $realValue = $realValue->format(DATE_ATOM);
            }

            if (is_array($realValue) && is_array($expectedValue)) {
                $this->assertCount(count($expectedValue), $realValue, $key);
                foreach ($realValue as $itemKey => $item) {
                    $this->assertArrayHasKey($itemKey, $expectedValue, $key);
                    if ($declaredList) {
                        $this->assertInstanceOf($declaredClass, $item, $key . '.' . $itemKey);
                    }
                    if ($item instanceof MessageEntity) {
                        $this->compareFields($item, $expectedValue[$itemKey]);
                    } else {
                        $this->assertEquals($expectedValue[$itemKey], $item, $key . '.' . $itemKey);
                    }
                }
                continue;
            }

            if (is_float($expectedValue) && is_float($realValue)) {
                $expectedValue = round($expectedValue, 2);
                $realValue = round($realValue, 2);
            }

            // Strict, so null, false, 0 and '' are told apart.
            $this->assertSame($expectedValue, $realValue, $key);
        }
    }

    /**
     * Returns the entity or date class the property is documented to hold, e.g. "@var AddressEntity" or
     * "@var CartItemEntity[]". The class is null for scalars, plain arrays and mixed types.
     *
     * @param \ReflectionProperty $property
     *
     * @return array Class name or null, and whether the property holds a list of them.
     */
    private function getDeclaredClass(\ReflectionProperty $property)
    {
        if (!preg_match('/@var\s+([^\s]+)/', (string) $property->getDocComment(), $matches)) {
            return [null, false];
        }

        $types = array_diff(explode('|', $matches[1]), ['null']);
        if (count($types) !== 1) {
            return [null, false];
        }

        $type = ltrim(reset($types), '\\');
        $isList = substr($type, -2) === '[]';
        $type = rtrim($type, '[]');
        if ($type === 'DateTime') {
            return [\DateTime::class, $isList];
        }

        $class = $this->resolveClassName($type, $property->getDeclaringClass());

        return [$class && is_subclass_of($class, MessageEntity::class) ? $class : null, $isList];
    }

    /**
     * @param string           $type  Short class name as written in the docblock.
     * @param \ReflectionClass $class The class whose file declares the property.
     *
     * @return string|null
     */
    private function resolveClassName($type, \ReflectionClass $class)
    {
        $source = (string) file_get_contents($class->getFileName());
        $pattern = '/^use\s+([\w\\\\]+\\\\' . preg_quote($type, '/') . ');/m';
        if (preg_match($pattern, $source, $matches)) {
            return $matches[1];
        }

        $sameNamespace = $class->getNamespaceName() . '\\' . $type;

        return class_exists($sameNamespace) ? $sameNamespace : null;
    }
}
