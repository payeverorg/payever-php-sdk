<?php

namespace Payever\Tests\Unit\Payever\Core\Base;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use PHPUnit\Framework\TestCase;

/**
 * Magic setters convert values as getFieldTypes() describes.
 */
class MessageEntityFieldTypesTest extends TestCase
{
    /**
     * @return MessageEntity
     */
    private function createEntity(): MessageEntity
    {
        return new class extends MessageEntity {
            /** @var CustomerEntity|null $customer */
            protected $customer;

            /** @var CustomerEntity[] $customers */
            protected $customers;

            /** @var CustomerEntity[]|null $optionalCustomers */
            protected $optionalCustomers;

            /** @var CustomerEntity[] $emptyCustomers */
            protected $emptyCustomers;

            /** @var \DateTime|null $createdAt */
            protected $createdAt;

            /** @var float|null $fee */
            protected $fee;

            /** @var bool $enabled */
            protected $enabled;

            /** @var mixed $plain */
            protected $plain;

            /** @var string $custom */
            protected $custom;

            /**
             * {@inheritdoc}
             */
            protected function getFieldTypes(): array
            {
                return [
                    'customer' => CustomerEntity::class,
                    'customers' => [CustomerEntity::class, []],
                    'optionalCustomers' => [CustomerEntity::class],
                    'emptyCustomers' => [CustomerEntity::class, []],
                    'createdAt' => FieldType::DATETIME,
                    'fee' => FieldType::FLOAT,
                    'enabled' => FieldType::BOOL,
                    'custom' => FieldType::BOOL,
                ];
            }

            /**
             * @return array
             */
            public function fieldTypes(): array
            {
                return $this->getFieldTypes();
            }

            /**
             * @param mixed $custom
             *
             * @return $this
             */
            public function setCustom($custom): self
            {
                $this->custom = 'custom:' . $custom;

                return $this;
            }
        };
    }

    public function testEntityField()
    {
        $entity = $this->createEntity();
        $customer = new CustomerEntity(['email' => 'a@b.c']);

        $this->assertSame($entity, $entity->setCustomer($customer));
        $this->assertSame($customer, $entity->getCustomer());

        $entity->setCustomer(json_decode('{"email":"d@e.f"}'));
        $this->assertInstanceOf(CustomerEntity::class, $entity->getCustomer());
        $this->assertSame('d@e.f', $entity->getCustomer()->getEmail());

        $entity->setCustomer('{"email":"d@e.f"}');
        $this->assertNull($entity->getCustomer());
    }

    public function testEntityListFieldUsesDefaultForEmptyValues()
    {
        $entity = $this->createEntity();

        $entity->setCustomers([['email' => 'a@b.c'], null, 5]);
        $this->assertCount(1, $entity->getCustomers());
        $this->assertContainsOnlyInstancesOf(CustomerEntity::class, $entity->getCustomers());

        $entity->setCustomers(null);
        $this->assertSame([], $entity->getCustomers());

        $entity->setOptionalCustomers(null);
        $this->assertNull($entity->getOptionalCustomers());
    }

    public function testEntityFieldIsNullForEmptyValues()
    {
        $entity = $this->createEntity();

        foreach ([null, '', 'not json', 5, []] as $value) {
            $entity->setCustomer(new CustomerEntity(['email' => 'a@b.c']));
            $this->assertNull($entity->setCustomer($value)->getCustomer());
        }
    }

    public function testEmptyDefaultGivesEmptyList()
    {
        $entity = $this->createEntity();

        $entity->setEmptyCustomers(null);

        $this->assertSame([], $entity->getEmptyCustomers());
    }

    public function testDateTimeAndBoolFields()
    {
        $entity = $this->createEntity();

        $entity->setCreatedAt('2024-03-15');
        $this->assertSame('2024-03-15', $entity->getCreatedAt()->format('Y-m-d'));

        $entity->setCreatedAt('not a date');
        $this->assertNull($entity->getCreatedAt());

        $entity->setEnabled('false');
        $this->assertFalse($entity->getEnabled());

        $entity->setEnabled('1');
        $this->assertTrue($entity->getEnabled());
    }

    public function testFloatField()
    {
        $entity = $this->createEntity();

        $this->assertSame(4.99, $entity->setFee('4.99')->getFee());
        $this->assertSame(5, $entity->setFee(5)->getFee());
        $this->assertSame(0, $entity->setFee('0')->getFee());
        $this->assertNull($entity->setFee(null)->getFee());
        $this->assertNull($entity->setFee(5)->setFee('abc')->getFee());
        $this->assertNull($entity->setFee('')->getFee());
    }

    public function testShortFormsNormalizeToArrayDescriptions()
    {
        $fields = $this->createEntity()->fieldTypes();
        $normalize = function (string $property) use ($fields) {
            return FieldType::normalize($fields[$property], 'Entity::$' . $property);
        };

        $this->assertSame(['type' => FieldType::ENTITY, 'class' => CustomerEntity::class], $normalize('customer'));
        $this->assertSame(
            ['type' => FieldType::ENTITY_LIST, 'class' => CustomerEntity::class, 'default' => null],
            $normalize('optionalCustomers')
        );
        $this->assertSame(
            ['type' => FieldType::ENTITY_LIST, 'class' => CustomerEntity::class, 'default' => []],
            $normalize('emptyCustomers')
        );
    }

    public function testNormalizeTurnsTypeConstantIntoArray()
    {
        $types = [FieldType::DATETIME, FieldType::BOOL, FieldType::FLOAT, FieldType::INT, FieldType::STRING, FieldType::BASE64];
        foreach ($types as $type) {
            $this->assertSame(['type' => $type], FieldType::normalize($type, 'Entity::$field'));
        }
    }

    public function testConvertWithoutEntity()
    {
        $entity = CustomerEntity::class;
        $list = [CustomerEntity::class];

        $this->assertSame(4.5, FieldType::convert(FieldType::FLOAT, '4.5', 'Entity::$fee'));
        $this->assertTrue(FieldType::convert(FieldType::BOOL, 'yes', 'Entity::$enabled'));
        $this->assertNull(FieldType::convert(FieldType::BOOL, 'maybe', 'Entity::$enabled'));
        $this->assertNull(FieldType::convert(FieldType::BOOL, '', 'Entity::$enabled'));
        $this->assertNull(FieldType::convert(FieldType::BOOL, null, 'Entity::$enabled'));
        $this->assertSame(
            'a@b.c',
            FieldType::convert($entity, ['email' => 'a@b.c'], 'Entity::$customer')->getEmail()
        );
        $this->assertNull(FieldType::convert($entity, null, 'Entity::$customer'));
        $this->assertNull(FieldType::convert($list, null, 'Entity::$customers'));
        $this->assertSame([], FieldType::convert([CustomerEntity::class, []], null, 'Entity::$customers'));
    }

    public function testUnlistedFieldIsStoredAsGiven()
    {
        $entity = $this->createEntity();
        $value = ['a' => 1];

        $entity->setPlain($value);

        $this->assertSame($value, $entity->getPlain());
    }

    public function testExplicitSetterTakesPriority()
    {
        $entity = $this->createEntity();

        $entity->setCustom('x');

        $this->assertSame('custom:x', $entity->getCustom());
    }

    public function testLoadConvertsFields()
    {
        $entity = $this->createEntity();

        $entity->load([
            'customer' => ['email' => 'a@b.c'],
            'customers' => [['email' => 'd@e.f']],
            'created_at' => '2024-03-15T10:00:00+00:00',
            'enabled' => 'true',
        ]);

        $this->assertInstanceOf(CustomerEntity::class, $entity->getCustomer());
        $this->assertCount(1, $entity->getCustomers());
        $this->assertInstanceOf(\DateTime::class, $entity->getCreatedAt());
        $this->assertTrue($entity->getEnabled());
        $this->assertSame(
            [
                'customer' => ['email' => 'a@b.c'],
                'customers' => [['email' => 'd@e.f']],
                'created_at' => '2024-03-15T10:00:00+00:00',
                'enabled' => true,
            ],
            $entity->toArray()
        );
    }

    /**
     * @return array
     */
    public static function invalidFieldProvider()
    {
        return [
            'verbose description' => [
                ['type' => FieldType::ENTITY, 'class' => CustomerEntity::class],
                'must be described as [Entity::class] or [Entity::class, []], got {"type":"entity"',
            ],
            'empty array' => [[], 'must be described as [Entity::class] or [Entity::class, []], got []'],
            'unknown type constant' => ['datetme', 'unknown type or entity class "datetme"'],
            'empty string' => ['', 'unknown type or entity class ""'],
            'bare entity constant' => [FieldType::ENTITY, 'has type "entity" without a class'],
            'bare entity list constant' => [FieldType::ENTITY_LIST, 'has type "entity_list" without a class'],
            'non-entity class' => [\stdClass::class, 'unknown type or entity class "stdClass"'],
            'unknown class in list' => [['Missing\\Entity'], 'unknown class "Missing\\Entity"'],
            'non-entity class in list' => [[\DateTime::class, []], 'class "DateTime" that is not a MessageEntity'],
            'list with other default' => [
                [CustomerEntity::class, 'x'],
                'must be described as [Entity::class] or [Entity::class, []], got ["Payever',
            ],
            'list with extra item' => [[CustomerEntity::class, [], 1], 'must be described as [Entity::class]'],
            'list with non-empty default' => [[CustomerEntity::class, [1]], 'must be described as [Entity::class]'],
            'list without class name' => [[5], 'must be described as [Entity::class]'],
            'integer' => [
                5,
                'must be described by a FieldType constant, Entity::class or [Entity::class], integer given',
            ],
            'boolean' => [
                true,
                'must be described by a FieldType constant, Entity::class or [Entity::class], boolean given',
            ],
        ];
    }

    /**
     * @dataProvider invalidFieldProvider
     *
     * @param mixed  $field
     * @param string $message
     */
    public function testInvalidFieldDescriptionThrows($field, string $message)
    {
        $entity = new class extends MessageEntity {
            /** @var mixed $value */
            protected $value;

            /** @var mixed $descriptor */
            public $descriptor = [];

            /**
             * {@inheritdoc}
             */
            protected function getFieldTypes(): array
            {
                return ['value' => $this->descriptor];
            }
        };
        $entity->descriptor = $field;

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage($message);

        $entity->setValue('x');
    }
}
