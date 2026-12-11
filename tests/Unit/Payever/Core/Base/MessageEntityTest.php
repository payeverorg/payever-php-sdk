<?php

namespace Payever\Tests\Unit\Payever\Core\Base;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Validation\EntityValidator;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FieldEntity;
use Payever\Sdk\Payments\Http\RequestEntity\Action\ShippingDetailsEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use PHPUnit\Framework\TestCase;

/**
 * Class MessageEntityTest
 *
 * @see \Payever\Sdk\Core\Base\MessageEntity
 */
class MessageEntityTest extends TestCase
{
    /**
     * @var MessageEntity
     */
    private $entity;

    /**
     * @inheritDoc
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->entity = $this->getMockForAbstractClass('Payever\Sdk\Core\Base\MessageEntity');
    }

    public function testSerialization()
    {
        $entity = $this->createStubEntity();

        $this->assertEquals('[]', (string) $entity);

        $entity->setStub('value');

        $this->assertEquals('{"stub":"value"}', (string) $entity);
    }

    public function testCastToStringDoesNotThrowOnEncodingFailure()
    {
        $entity = $this->createStubEntity();
        $entity->setStub("\xB1\x31");

        $this->assertSame('', (string) $entity);
    }

    public function testToStringThrowsOnEncodingFailure()
    {
        $entity = $this->createStubEntity();
        $entity->setStub("\xB1\x31");

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('JSON Encode Error');
        $this->expectExceptionCode(JSON_ERROR_UTF8);

        $entity->toString();
    }

    public function testGettingNotExistingProperty()
    {
        $this->assertNull($this->entity->getNonexistent());
    }

    public function testSettingNotExistingPropertyIsIgnored()
    {
        $entity = $this->createStubEntity()->setStub('value');

        $this->assertSame($entity, $entity->setNonexistent('ignored'));
        $this->assertSame(['stub' => 'value'], $entity->toArray());
    }

    public function testSetterWithoutValueChangesNothing()
    {
        $entity = new ShippingDetailsEntity(['trackingNumber' => 'T1']);

        $this->assertSame($entity, $entity->setTrackingNumber());
        $this->assertSame('T1', $entity->getTrackingNumber());
    }

    public function testSetterWithNullClearsValue()
    {
        $entity = new ShippingDetailsEntity(['trackingNumber' => 'T1']);

        $this->assertNull($entity->setTrackingNumber(null)->getTrackingNumber());
    }

    /**
     * Only get* and set* are magic. Any other unknown method fails like a normal undefined method,
     * so a typo is not silently ignored.
     *
     * @dataProvider unknownMethodProvider
     */
    public function testUnknownMethodThrowsBadMethodCallException(string $method)
    {
        $entity = $this->createStubEntity();

        try {
            $entity->{$method}('value');
            $this->fail('BadMethodCallException expected');
        } catch (\BadMethodCallException $exception) {
            $this->assertSame(
                sprintf('Call to undefined method %s::%s()', get_class($entity), $method),
                $exception->getMessage()
            );
        }
        $this->assertNull($entity->getStub(), 'the failed call changes nothing');
    }

    public static function unknownMethodProvider(): array
    {
        return [
            'is prefix' => ['isStub'],
            'no prefix' => ['stub'],
            'shorter than a prefix' => ['ge'],
            'other verb' => ['unsetStub'],
        ];
    }

    public function testEntityIsNotArrayAccessible()
    {
        $this->assertNotInstanceOf(\ArrayAccess::class, $this->createStubEntity());
    }

    /**
     * Each key is passed to its setter.
     */
    public function testLoadUsesSetter()
    {
        $entity = $this->createStubEntity();

        $entity->load(['stub' => '  padded  ']);

        $this->assertSame('padded', $entity->getStub());
    }

    public static function loadKeyProvider(): array
    {
        // Each case: entity, key the value is loaded with, property value as the getter returns it, getter.
        return [
            'camel property, snake key' => [new ShippingDetailsEntity(), 'tracking_number', 'T1', 'getTrackingNumber'],
            'camel property, camel key' => [new ShippingDetailsEntity(), 'trackingNumber', 'T1', 'getTrackingNumber'],
            'snake property, camel key' => [new PaymentDataEntity(), 'forceRedirect', true, 'getForceRedirect'],
            'snake property, snake key' => [new PaymentDataEntity(), 'force_redirect', true, 'getForceRedirect'],
            'default, snake key' => [new CustomerEntity(), 'social_security_number', '123', 'getSocialSecurityNumber'],
            'default, camel key' => [new CustomerEntity(), 'socialSecurityNumber', '123', 'getSocialSecurityNumber'],
        ];
    }

    /**
     * Snake case and camel case keys reach the same property, also on entities that keep the JSON names
     * (UNDERSCORE_ON_SERIALIZATION = false).
     *
     * @dataProvider loadKeyProvider
     */
    public function testLoadResolvesSnakeAndCamelKeys(MessageEntity $entity, string $key, $value, string $getter)
    {
        $entity->load([$key => $value]);

        $this->assertSame($value, $entity->{$getter}());
    }

    /**
     * @return array
     */
    public static function invalidLoadDataProvider()
    {
        return [
            'JSON string' => ['{"email":"a@example.com"}'],
            'plain string' => ['abc'],
            'number' => [5],
            'bool' => [true],
        ];
    }

    /**
     * @dataProvider invalidLoadDataProvider
     *
     * @param mixed $data
     */
    public function testLoadThrowsForInvalidData($data)
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid data for ' . CustomerEntity::class);

        (new CustomerEntity())->load($data);
    }

    /**
     * Integer and unknown keys are ignored. No dynamic property is created and nothing extra is sent to the API.
     */
    public function testLoadIgnoresIntAndUnknownKeys()
    {
        $customer = new CustomerEntity(['email' => 'a@example.com']);

        $customer->load([0 => 'x', 'foo_bar' => 1]);

        $this->assertFalse(property_exists($customer, 'fooBar'));
        $this->assertFalse(property_exists($customer, 'foo_bar'));
        $this->assertSame(['email' => 'a@example.com'], $customer->toArray());
    }

    /**
     * @see \Payever\Sdk\Core\Base\MessageEntity::isValid()
     */
    public function testIsValid()
    {
        $this->assertEmpty($this->entity->getRequiredFields());
        $this->assertTrue($this->entity->isValid());
    }

    /**
     * Missing fields are named as in getRequiredFields(), also when the property is camel case.
     *
     * @see \Payever\Sdk\Core\Validation\EntityValidator::getMissingFields()
     */
    public function testGetMissingRequiredListsUnsetFields()
    {
        $entity = $this->createEntityWithRequiredFields();

        $this->assertSame(['amount', 'payment_id'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());

        $entity->load(['amount' => 0, 'payment_id' => 'p-1']);

        $this->assertSame([], EntityValidator::getMissingFields($entity));
        $this->assertTrue($entity->isValid());
    }

    /**
     * @see \Payever\Sdk\Core\Validation\EntityValidator::getMissingFields()
     */
    public function testEmptyStringCountsAsMissing()
    {
        $entity = $this->createEntityWithRequiredFields();
        $entity->load(['amount' => '', 'payment_id' => 'p-1']);

        $this->assertSame(['amount'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());

        $entity->load(['amount' => false]);

        $this->assertSame([], EntityValidator::getMissingFields($entity), 'false and 0 are values');
    }

    public function testGetMissingRequiredWithoutUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $paymentId;

            public function getRequiredFields(): array
            {
                return ['paymentId'];
            }
        };

        $this->assertSame(['paymentId'], EntityValidator::getMissingFields($entity));
    }

    public function testGetMissingRequiredFindsSnakeCasePropertyWithoutUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $force_redirect;

            public function getRequiredFields(): array
            {
                return ['force_redirect'];
            }
        };

        $this->assertSame(['force_redirect'], EntityValidator::getMissingFields($entity));

        $entity->setForceRedirect(false);

        $this->assertSame([], EntityValidator::getMissingFields($entity));
    }

    /**
     * Paths of child entities use the field names sent to the API.
     */
    public function testMissingFieldPathsKeepJsonNamesWithoutUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $returnAddress;

            protected function getFieldTypes(): array
            {
                return ['returnAddress' => CustomerAddressEntity::class];
            }
        };
        $entity->setReturnAddress(['city' => 'Berlin']);

        $this->assertContains('returnAddress.street', EntityValidator::getMissingFields($entity));
        $this->assertArrayHasKey('returnAddress', $entity->toArray());
    }

    public function testRequiredFieldWithoutPropertyThrows()
    {
        $entity = new class extends MessageEntity {
            /** @var mixed */
            protected $paymentId;

            public function getRequiredFields(): array
            {
                return ['payment_idd'];
            }
        };

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('::$payment_idd has no property');

        $entity->isValid();
    }

    /**
     * Entities that keep JSON names as properties may have snake_case properties without accessors.
     */
    public function testMagicAccessorsFindSnakeCasePropertyWithoutUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $some_value;
        };

        $entity->setSomeValue('x');

        $this->assertSame('x', $entity->getSomeValue());
        $this->assertSame(['some_value' => 'x'], $entity->toArray());
    }

    public function testMagicAccessorsIgnoreSnakeCasePropertyWithUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            /** @var mixed */
            protected $some_value = 'default';
        };

        $entity->setSomeValue('x');

        $this->assertNull($entity->getSomeValue());
        $this->assertSame(['some_value' => 'default'], $entity->toArray());
    }

    public function testMagicAccessorsPreferCamelCaseProperty()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $fooBar;

            /** @var mixed */
            protected $foo_bar = 'snake';
        };

        $entity->setFooBar('camel');

        $this->assertSame('camel', $entity->getFooBar());
        $this->assertSame(['fooBar' => 'camel', 'foo_bar' => 'snake'], $entity->toArray());
    }

    /**
     * @return MessageEntity Entity with a declared "stub" property whose setter trims the value.
     */
    private function createStubEntity(): MessageEntity
    {
        return new class extends MessageEntity {
            /** @var mixed */
            protected $stub;

            /**
             * @param mixed $stub
             *
             * @return $this
             */
            public function setStub($stub): self
            {
                $this->stub = is_string($stub) ? trim($stub) : $stub;

                return $this;
            }
        };
    }

    /**
     * @see \Payever\Sdk\Core\Validation\EntityValidator::getMissingFields()
     */
    public function testMissingFieldsOfChildEntitiesHavePath()
    {
        $entity = $this->createEntityWithChildren();
        $entity->load([
            'customer' => ['email' => 'a@example.com'],
            'fields' => [['field' => 'amount'], ['alias' => 'Total']],
        ]);

        $this->assertSame(['customer.type', 'fields.1.field'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());

        $entity->load([
            'customer' => ['type' => 'person', 'email' => 'a@example.com'],
            'fields' => [['field' => 'amount'], ['field' => 'total', 'alias' => 'Total']],
        ]);

        $this->assertSame([], EntityValidator::getMissingFields($entity));
        $this->assertTrue($entity->isValid());
    }

    /**
     * Fields missing in a grandchild are reported with the full path.
     *
     * @see \Payever\Sdk\Core\Validation\EntityValidator::getMissingFields()
     */
    public function testMissingFieldsOfNestedChildrenHaveFullPath()
    {
        $request = new CompanySearchRequest([
            'company' => ['name' => 'ACME', 'custom' => ['type' => 'vat']],
            'address' => ['country' => 'DE'],
        ]);

        $this->assertSame(['company.custom.value'], EntityValidator::getMissingFields($request));
        $this->assertFalse($request->isValid());

        $request->load(['company' => ['name' => 'ACME', 'custom' => ['type' => 'vat', 'value' => 'DE123']]]);

        $this->assertSame([], EntityValidator::getMissingFields($request));
        $this->assertTrue($request->isValid());
    }

    /**
     * A child that needs one of two fields reports the missing one with its path.
     *
     * @see \Payever\Sdk\Core\Base\MessageEntity::isValid()
     */
    public function testChildEntityRulesMakeParentInvalid()
    {
        $entity = $this->createEntityWithChildren();
        $entity->load(['customer' => ['type' => 'person']]);

        $this->assertSame(['customer.email'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid(), 'the customer has no email or phone');
    }

    /**
     * @see \Payever\Sdk\Core\Base\MessageEntity::isValid()
     */
    public function testEmptyChildFieldsAreValid()
    {
        $this->assertTrue($this->createEntityWithChildren()->isValid());
    }

    /**
     * @return MessageEntity
     */
    private function createEntityWithChildren(): MessageEntity
    {
        return new class extends MessageEntity {
            /** @var CustomerEntity|null */
            protected $customer;

            /** @var FieldEntity[]|null */
            protected $fields;

            protected function getFieldTypes(): array
            {
                return [
                    'customer' => CustomerEntity::class,
                    'fields' => [FieldEntity::class],
                ];
            }
        };
    }

    /**
     * @return MessageEntity
     */
    private function createEntityWithRequiredFields(): MessageEntity
    {
        return new class extends MessageEntity {
            /** @var mixed */
            protected $amount;

            /** @var mixed */
            protected $paymentId;

            /** @var mixed */
            protected $reference;

            public function getRequiredFields(): array
            {
                return ['amount', 'payment_id'];
            }
        };
    }

    public function testToArrayKeepsKeysOfPlainArrays()
    {
        $request = new VerifyPaymentRequest();
        $request->setCustom(['orderId' => 5, 'EUR' => ['sizeEU' => 42, 'empty' => null]]);

        $this->assertSame(['custom' => ['orderId' => 5, 'EUR' => ['sizeEU' => 42]]], $request->toArray());
    }
}
