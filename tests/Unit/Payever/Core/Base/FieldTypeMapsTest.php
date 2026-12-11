<?php

namespace Payever\Tests\Unit\Payever\Core\Base;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Validation\EntityValidator;
use PHPUnit\Framework\TestCase;

/**
 * Every entity's getFieldTypes() map is valid and every required field has a property, so a typo fails here
 * instead of on the first magic set or validation.
 */
class FieldTypeMapsTest extends TestCase
{
    /**
     * @return string[] Concrete MessageEntity subclasses in lib/
     */
    private function getEntityClasses(): array
    {
        $classes = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(dirname(__DIR__, 5) . '/lib'));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $code = file_get_contents($file->getPathname());
            if (
                !preg_match('/^namespace ([\w\\\\]+);/m', $code, $namespace)
                || !preg_match('/^(?:abstract |final )?class (\w+)/m', $code, $class)
            ) {
                continue;
            }

            $name = $namespace[1] . '\\' . $class[1];
            if (is_subclass_of($name, MessageEntity::class) && !(new \ReflectionClass($name))->isAbstract()) {
                $classes[] = $name;
            }
        }

        sort($classes);

        return $classes;
    }

    public function testAllFieldTypeMapsAreValid()
    {
        $classes = $this->getEntityClasses();
        $this->assertGreaterThan(100, count($classes), 'Entity classes were not found');

        $checked = 0;
        foreach ($classes as $class) {
            $reflection = new \ReflectionClass($class);
            $method = $reflection->getMethod('getFieldTypes');
            $method->setAccessible(true);

            foreach ($method->invoke($reflection->newInstanceWithoutConstructor()) as $property => $field) {
                $name = $class . '::$' . $property;
                FieldType::normalize($field, $name);
                $this->assertTrue($reflection->hasProperty($property), sprintf('%s has no such property', $name));
                $checked++;
            }
        }

        $this->assertGreaterThan(100, $checked, 'No fields were checked');
    }

    public function testAllRequiredFieldsHaveProperties()
    {
        $checked = 0;
        foreach ($this->getEntityClasses() as $class) {
            $entity = (new \ReflectionClass($class))->newInstanceWithoutConstructor();
            EntityValidator::getMissingFields($entity);
            $checked += count($entity->getRequiredFields());
        }

        $this->assertGreaterThan(50, $checked, 'No required fields were checked');
    }
}
