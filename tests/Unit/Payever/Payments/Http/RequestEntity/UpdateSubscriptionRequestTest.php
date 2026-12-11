<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Payments\Enum\SubscriptionEnum;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * @see \Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest
 */
class UpdateSubscriptionRequestTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'status' => SubscriptionEnum::STATUS_ACTIVE,
        'mode' => SubscriptionEnum::MODE_RECURRING,
        'mandate_id' => 'mandate-1',
        'collection' => SubscriptionEnum::COLLECTION_AUTOMATIC,
        'recurring' => array(
            'interval_unit' => SubscriptionEnum::INTERVAL_UNIT_WEEK,
            'interval_count' => 2,
        ),
    );

    public function getEntity()
    {
        return new UpdateSubscriptionRequest();
    }

    public function testRecurringIsEntity()
    {
        $recurring = new SubscriptionRecurringEntity(static::$scheme['recurring']);
        $request = new UpdateSubscriptionRequest();
        $request->setRecurring($recurring);
        $this->assertSame($recurring, $request->getRecurring());

        $request = new UpdateSubscriptionRequest(array('recurring' => static::$scheme['recurring']));
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $request->getRecurring());
        $this->assertSame(2, $request->getRecurring()->getIntervalCount());

        $request = new UpdateSubscriptionRequest(json_decode(json_encode(static::$scheme)));
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $request->getRecurring());
        $this->assertSame('week', $request->getRecurring()->getIntervalUnit());
    }

    public function testOnlySetFieldsAreSent()
    {
        $request = new UpdateSubscriptionRequest();
        $request->setCollection(SubscriptionEnum::COLLECTION_MANUAL);

        $this->assertSame(array('collection' => 'manual'), $request->toArray());
    }

    /**
     * @return array
     */
    public static function emptyValueProvider()
    {
        return array(
            'null' => array(null),
            'empty array' => array(array()),
            'empty string' => array(''),
        );
    }

    /**
     * @dataProvider emptyValueProvider
     *
     * @param mixed $value
     */
    public function testRecurringIsNullForEmptyValue($value)
    {
        $request = new UpdateSubscriptionRequest(array('recurring' => static::$scheme['recurring']));
        $request->setRecurring($value);

        $this->assertNull($request->getRecurring());
    }

    /**
     * @return array
     */
    public static function invalidValueProvider()
    {
        return array(
            'invalid json' => array('{not json'),
            'int' => array(5),
        );
    }

    /**
     * @dataProvider invalidValueProvider
     *
     * @param mixed $value
     */
    public function testRecurringThrowsForInvalidValue($value)
    {
        $this->expectException(\Payever\Sdk\Core\Exception\ValidationException::class);

        (new UpdateSubscriptionRequest())->setRecurring($value);
    }
}
