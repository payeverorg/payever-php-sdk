<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Helper\StringHelper;

abstract class AbstractRequestEntityTestCase extends AbstractMessageEntityTestCase
{
    /**
     * @inheritdoc
     */
    public function testEntity()
    {
        $entity = parent::testEntity();

        $this->assertRequestEntityInvalid($entity);

        return $entity;
    }

    /**
     * @param MessageEntity $entity
     */
    protected function assertRequestEntityInvalid(MessageEntity $entity)
    {
        $required = $entity->getRequiredFields();

        if (!empty($required)) {
            foreach ($required as $field) {
                $innerEntity = clone $entity;

                $property = new \ReflectionProperty(
                    $innerEntity,
                    $innerEntity::UNDERSCORE_ON_SERIALIZATION ? StringHelper::camelize($field) : $field
                );
                $property->setAccessible(true);
                $property->setValue($innerEntity, null);
                $this->assertFalse($innerEntity->isValid());
            }
        }
    }
}
