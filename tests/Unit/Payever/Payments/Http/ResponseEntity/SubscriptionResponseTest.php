<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\ResponseEntity;

use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Call\SubscriptionCall;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\SubscriptionResult;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;
use PHPUnit\Framework\TestCase;

/**
 * Subscription responses with the body shapes returned by the staging API, decoded as Response::load() does.
 *
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse
 */
class SubscriptionResponseTest extends TestCase
{
    private const SUBSCRIPTION = '{"_id":"sub-1","business_id":"biz-1","status":"active","payments":["pay-1","pay-2"],'
        . '"mode":"recurring","mandate_id":"mandate-1","recurring":{"interval_unit":"month","interval_count":1,'
        . '"start_date":"2025-01-01T00:00:00.000Z"},"collection":"automatic"}';

    public function testRetrieveResponse()
    {
        $response = new SubscriptionResponse(json_decode('{"call":{"subscriptionId":"sub-1"},"result":'
            . self::SUBSCRIPTION . '}'));

        $this->assertInstanceOf(SubscriptionCall::class, $response->getCall());
        $this->assertSame('sub-1', $response->getCall()->getSubscriptionId());
        $this->assertSubscription($response->getResult());
        $this->assertTrue($response->isValid());
    }

    public function testDocumentedCallFields()
    {
        $response = new SubscriptionResponse(json_decode('{"call":{"id":"call-1","status":"success",'
            . '"created_at":"2025-01-01T10:00:00.000Z"},"result":' . self::SUBSCRIPTION . '}'));

        $call = $response->getCall();
        $this->assertSame('call-1', $call->getId());
        $this->assertSame('success', $call->getStatus());
        $this->assertSame('2025-01-01', $call->getCreatedAt()->format('Y-m-d'));
        $this->assertNull($call->getSubscriptionId());
    }

    public function testListResponse()
    {
        $response = new ListSubscriptionsResponse(json_decode('{"items":[' . self::SUBSCRIPTION . ','
            . '{"_id":"sub-2","status":"canceled"}],"limit":10,"page":1,"total":2}'));

        $result = $response->getResult();

        $this->assertCount(2, $result);
        $this->assertSubscription($result[0]);
        $this->assertSame('sub-2', $result[1]->getId());
        $this->assertSame('canceled', $result[1]->getStatus());
        $this->assertSame(10, $response->getLimit());
        $this->assertSame(1, $response->getPage());
        $this->assertSame(2, $response->getTotal());
        $this->assertTrue($response->isValid());
    }

    public function testEmptyListResponse()
    {
        $response = new ListSubscriptionsResponse(json_decode('{"items":[],"limit":10,"page":1,"total":0}'));

        $this->assertSame(array(), $response->getResult());
        $this->assertSame(0, $response->getTotal());
    }

    public function testHistoryResponse()
    {
        $response = new SubscriptionHistoryResponse(json_decode(
            '[{"id":"pay-1","status":"STATUS_PAID","specific_status":"PAID","amount":10,"total":10,"currency":"EUR",'
            . '"created_at":"2025-01-01T00:00:00.000Z","items":[{"identifier":"sku-1","name":"Item","price":10,'
            . '"quantity":1}]},{"id":"pay-2","status":"STATUS_NEW"}]'
        ));

        $result = $response->getResult();

        $this->assertCount(2, $result);
        $this->assertContainsOnlyInstancesOf(PaymentResult::class, $result);
        $this->assertSame('pay-1', $result[0]->getId());
        $this->assertSame('STATUS_PAID', $result[0]->getStatus());
        $this->assertSame('EUR', $result[0]->getCurrency());
        $this->assertSame('pay-2', $result[1]->getId());
        $this->assertTrue($response->isValid());
    }

    public function testEmptyHistoryResponse()
    {
        /* Response::load() calls load() directly. The constructor skips empty data. */
        $response = new SubscriptionHistoryResponse();
        $response->load(json_decode('[]'));

        $this->assertSame(array(), $response->getResult());
    }

    /**
     * @param mixed $subscription
     */
    private function assertSubscription($subscription)
    {
        $this->assertInstanceOf(SubscriptionResult::class, $subscription);
        $this->assertSame('sub-1', $subscription->getId());
        $this->assertSame('biz-1', $subscription->getBusinessId());
        $this->assertSame('active', $subscription->getStatus());
        $this->assertSame(array('pay-1', 'pay-2'), $subscription->getPayments());
        $this->assertSame('recurring', $subscription->getMode());
        $this->assertSame('mandate-1', $subscription->getMandateId());
        $this->assertSame('automatic', $subscription->getCollection());
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $subscription->getRecurring());
        $this->assertSame('month', $subscription->getRecurring()->getIntervalUnit());
        $this->assertSame(1, $subscription->getRecurring()->getIntervalCount());
        $this->assertSame('2025-01-01T00:00:00.000Z', $subscription->getRecurring()->getStartDate());
    }

    /**
     * @return array
     */
    public static function emptyOrInvalidValueProvider()
    {
        return array(
            'null' => array(null),
            'empty array' => array(array()),
            'empty string' => array(''),
            'invalid json' => array('{not json'),
            'int' => array(5),
        );
    }

    /**
     * @dataProvider emptyOrInvalidValueProvider
     *
     * @param mixed $value
     */
    public function testResultRecurringIsEmptyForEmptyOrInvalidValue($value)
    {
        $result = new SubscriptionResult(array('recurring' => array('interval_unit' => 'month')));
        $result->setRecurring($value);

        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $result->getRecurring());
        $this->assertSame(array(), $result->getRecurring()->toArray());
        $this->assertArrayNotHasKey('recurring', $result->toArray());
    }

    public function testResultRecurringFromEntityOrDecodedObject()
    {
        $recurring = new SubscriptionRecurringEntity(array('interval_unit' => 'month'));
        $result = (new SubscriptionResult())->setRecurring($recurring);
        $this->assertSame($recurring, $result->getRecurring());

        $result = (new SubscriptionResult())->setRecurring(json_decode('{"interval_unit":"week"}'));
        $this->assertInstanceOf(SubscriptionRecurringEntity::class, $result->getRecurring());
        $this->assertSame('week', $result->getRecurring()->getIntervalUnit());
    }
}
