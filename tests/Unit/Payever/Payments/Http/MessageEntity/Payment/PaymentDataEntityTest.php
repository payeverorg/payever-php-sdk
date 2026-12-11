<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity\Payment;

use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * Class PaymentDataEntityTest
 *
 * @see \Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity
 */
class PaymentDataEntityTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'birthdate' => self::DEFAULT_STUB_DATE,
        'conditionsAccepted' => true,
        'riskSessionId' => 'stub-session-id',
        'frontendFinishUrl' => 'https://example.com',
        'frontendCancelUrl' => 'https://example.com',
        'force_redirect' => true,
        'organization_name' => 'Organization Name',
        'street_type' => 'Street',
        'floor' => '1',
        'door' => '1',
        'block' => '1',
    );

    public function getEntity()
    {
        return new PaymentDataEntity();
    }

    /**
     * Payment data as decoded from the API response (stdClass) with a null birthdate.
     */
    public function testLoadFromApiResponseWithNullBirthdate()
    {
        $entity = new PaymentDataEntity(json_decode('{"birthdate":null,"riskSessionId":"stub"}'));

        $this->assertNull($entity->getBirthdate());
        $this->assertSame('stub', $entity->getRiskSessionId());
    }

    /**
     * Payment data as decoded from the API response (stdClass) with null typed fields.
     */
    public function testLoadFromApiResponseWithNullTypedFields()
    {
        $entity = new PaymentDataEntity(
            json_decode('{"force_redirect":null,"organization_name":null,"street_type":null,"riskSessionId":"stub"}')
        );

        $this->assertNull($entity->getForceRedirect());
        $this->assertNull($entity->getOrganizationName());
        $this->assertNull($entity->getStreetType());
        $this->assertSame('stub', $entity->getRiskSessionId());
    }

    /**
     * $force_redirect has no getter of its own. The magic getter finds the snake_case property.
     */
    public function testForceRedirectGetterReturnsSetValue()
    {
        $entity = (new PaymentDataEntity())->setForceRedirect(true);

        $this->assertTrue($entity->getForceRedirect());
        $this->assertSame(['force_redirect' => true], $entity->toArray());
    }

    public function testForceRedirectIsReadAfterLoad()
    {
        $entity = new PaymentDataEntity(json_decode('{"force_redirect":false}'));

        $this->assertFalse($entity->getForceRedirect());
    }

    /**
     * Every field except birthdate goes through the magic accessors, for camelCase and snake_case properties alike.
     * The request keeps each property name as it is.
     */
    public function testFieldsWorkThroughMagicAccessors()
    {
        $entity = (new PaymentDataEntity())
            ->setConditionsAccepted(true)
            ->setRiskSessionId('risk-session')
            ->setFrontendFinishUrl('https://example.com/finish')
            ->setFrontendCancelUrl('https://example.com/cancel')
            ->setForceRedirect(false)
            ->setOrganizationName('Company')
            ->setStreetType('Avenue')
            ->setFloor('2')
            ->setDoor('B')
            ->setBlock('C');

        $this->assertTrue($entity->getConditionsAccepted());
        $this->assertSame('risk-session', $entity->getRiskSessionId());
        $this->assertSame('https://example.com/finish', $entity->getFrontendFinishUrl());
        $this->assertSame('https://example.com/cancel', $entity->getFrontendCancelUrl());
        $this->assertFalse($entity->getForceRedirect());
        $this->assertSame('Company', $entity->getOrganizationName());
        $this->assertSame('Avenue', $entity->getStreetType());
        $this->assertSame('2', $entity->getFloor());
        $this->assertSame('B', $entity->getDoor());
        $this->assertSame('C', $entity->getBlock());
        $this->assertSame(
            [
                'conditionsAccepted' => true,
                'riskSessionId' => 'risk-session',
                'frontendFinishUrl' => 'https://example.com/finish',
                'frontendCancelUrl' => 'https://example.com/cancel',
                'force_redirect' => false,
                'organization_name' => 'Company',
                'street_type' => 'Avenue',
                'floor' => '2',
                'door' => 'B',
                'block' => 'C',
            ],
            $entity->toArray()
        );
    }
}
