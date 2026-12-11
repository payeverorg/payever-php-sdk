<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\MessageEntity;

use Payever\Sdk\Payments\Enum\SubscriptionEnum;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionEntity;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * @see \Payever\Sdk\Payments\Http\MessageEntity\SubscriptionEntity
 */
class SubscriptionEntityTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'mode' => 'subscription',
        'collection' => SubscriptionEnum::COLLECTION_AUTOMATIC,
        'mandate_id' => 'mandate-id',
        'status' => 'active',
        'recurring' => array(
            'interval_unit' => 'month',
            'interval_count' => 1,
            'start_date' => '2026-01-01',
            'trial_days' => 14,
        ),
        'end_date' => '2027-01-01T00:00:00+00:00',
    );

    public function getEntity()
    {
        return new SubscriptionEntity();
    }

    public function testRecurringIsEntity()
    {
        $entity = new SubscriptionEntity(static::$scheme);
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $entity->getRecurring());

        $entity = new SubscriptionEntity(array('recurring' => static::$scheme['recurring']));
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $entity->getRecurring());
        $this->assertEquals('month', $entity->getRecurring()->getIntervalUnit());
    }

    public function testMetadataKeepsKeys()
    {
        $entity = new SubscriptionEntity(array('metadata' => array('orderId' => '42', 'plan' => 'gold')));

        $this->assertSame(array('orderId' => '42', 'plan' => 'gold'), $entity->getMetadata());
        $this->assertSame('{"metadata":{"orderId":"42","plan":"gold"}}', $entity->toString());

        $entity->setMetadata(array());
        $this->assertSame('{"metadata":{}}', $entity->toString());

        $entity->setMetadata(null);
        $this->assertNull($entity->getMetadata());
        $this->assertSame(array(), $entity->toArray());
    }
}
