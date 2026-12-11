<?php

namespace Payever\Tests\Unit\Payever\Core\Validation;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Validation\EntityValidator;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Validation\EntityValidator
 */
class EntityValidatorTest extends TestCase
{
    /**
     * A required field with a digit after a letter is found on entities that keep JSON names.
     */
    public function testRequiredFieldWithDigitWithoutUnderscoreOnSerialization()
    {
        $entity = new class extends MessageEntity {
            public const UNDERSCORE_ON_SERIALIZATION = false;

            /** @var mixed */
            protected $address_line2;

            public function getRequiredFields(): array
            {
                return ['address_line2'];
            }

            public function setAddressLine2(string $value): self
            {
                $this->address_line2 = $value;

                return $this;
            }
        };

        $this->assertSame(['address_line2'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());

        $entity->setAddressLine2('Floor 2');

        $this->assertSame([], EntityValidator::getMissingFields($entity));
        $this->assertTrue($entity->isValid());
    }

    /**
     * A child set by an explicit setter, not listed in getFieldTypes(), is checked too.
     */
    public function testChildWithoutFieldTypeIsChecked()
    {
        $entity = new class extends MessageEntity {
            /** @var CustomerEntity[]|null */
            protected $customers;

            /**
             * @param CustomerEntity[] $customers
             *
             * @return $this
             */
            public function setCustomers(array $customers): self
            {
                $this->customers = $customers;

                return $this;
            }
        };
        $entity->setCustomers([
            new CustomerEntity(['type' => 'person', 'email' => 'a@example.com']),
            new CustomerEntity(),
        ]);

        $this->assertSame(['customers.1.type', 'customers.1.email'], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());
    }

    /**
     * A child's own isValid() rule makes the parent invalid without a missing field.
     */
    public function testChildRuleMakesParentInvalid()
    {
        $entity = $this->createParent($this->createChild(false));

        $this->assertSame([], EntityValidator::getMissingFields($entity));
        $this->assertFalse($entity->isValid());
        $this->assertTrue($this->createParent($this->createChild(true))->isValid());
    }

    /**
     * isValid() reads the required fields of each entity once.
     */
    public function testEachChildIsCheckedOnce()
    {
        $grandchild = $this->createChild(true);
        $child = $this->createChild(true, $grandchild);

        $this->assertTrue($this->createParent($child)->isValid());
        $this->assertSame(1, $child->calls);
        $this->assertSame(1, $grandchild->calls);
    }

    /**
     * @param MessageEntity $child
     *
     * @return MessageEntity
     */
    private function createParent(MessageEntity $child): MessageEntity
    {
        $parent = new class extends MessageEntity {
            /** @var MessageEntity */
            protected $child;

            public function setChild(MessageEntity $child): self
            {
                $this->child = $child;

                return $this;
            }
        };

        return $parent->setChild($child);
    }

    /**
     * @param bool               $valid Result of the child's own rule.
     * @param MessageEntity|null $child
     *
     * @return MessageEntity Entity that counts how often its required fields are read.
     */
    private function createChild(bool $valid, ?MessageEntity $child = null): MessageEntity
    {
        $entity = new class extends MessageEntity {
            /** @var int */
            public $calls = 0;

            /** @var bool */
            private $valid;

            /** @var MessageEntity|null */
            protected $child;

            public function setUp(bool $valid, ?MessageEntity $child): self
            {
                $this->valid = $valid;
                $this->child = $child;

                return $this;
            }

            public function isValid(): bool
            {
                return parent::isValid() && $this->valid;
            }

            public function getRequiredFields(): array
            {
                $this->calls++;

                return [];
            }
        };

        return $entity->setUp($valid, $child);
    }
}
