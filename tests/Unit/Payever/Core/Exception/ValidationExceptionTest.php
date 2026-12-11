<?php

namespace Payever\Tests\Unit\Payever\Core\Exception;

use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\RequestEntity\AuthenticationRequest;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Exception\ValidationException
 */
class ValidationExceptionTest extends TestCase
{
    public function testNamesMissingFields()
    {
        $entity = new class extends RequestEntity {
            /** @var mixed */
            protected $amount;

            /** @var mixed */
            protected $paymentId;

            public function getRequiredFields(): array
            {
                return ['amount', 'payment_id'];
            }
        };
        $entity->setAmount(10);

        $exception = ValidationException::forEntity($entity);

        $this->assertSame('Request entity is not valid, missing required fields: payment_id', $exception->getMessage());
        $this->assertSame(['payment_id'], $exception->getMissingFields());
    }

    /**
     * The entity checks more than required fields, e.g. an unknown scope.
     */
    public function testEntityInvalidForOtherReasonsHasNoMissingFields()
    {
        $entity = new AuthenticationRequest([
            'client_id' => 'id',
            'client_secret' => 'secret',
            'grant_type' => OauthTokenInterface::GRAND_TYPE_OBTAIN_TOKEN,
            'scope' => 'unknown',
        ]);
        $this->assertFalse($entity->isValid());

        $exception = ValidationException::forEntity($entity);

        $this->assertSame('Request entity is not valid', $exception->getMessage());
        $this->assertSame([], $exception->getMissingFields());
    }

    public function testWithoutEntity()
    {
        $exception = ValidationException::forEntity(null);

        $this->assertSame('Request entity is not valid', $exception->getMessage());
        $this->assertSame([], $exception->getMissingFields());
    }
}
