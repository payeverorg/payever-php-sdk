<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Payments\Enum\SubscriptionEnum;
use Payever\Sdk\Payments\Http\RequestEntity\ListSubscriptionsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ReactivateSubscriptionRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;
use Payever\Sdk\Payments\SubscriptionsApiClient;

/**
 * @see \Payever\Sdk\Payments\SubscriptionsApiClient
 */
class SubscriptionsApiClientTest extends AbstractApiClientTestCase
{
    /** @var SubscriptionsApiClient */
    private $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new SubscriptionsApiClient($this->connection);
    }

    /**
     * @return array
     */
    public static function requestProvider()
    {
        return [
            'list' => ['listSubscriptionsRequest', [], 'GET', '/api/v3/payment-subscription/list'],
            'retrieve' => ['retrieveSubscriptionRequest', ['sub-1'], 'GET', '/api/v3/payment-subscription/sub-1'],
            'update' => [
                'updateSubscriptionRequest',
                ['sub-1', new UpdateSubscriptionRequest()],
                'POST',
                '/api/v3/payment-subscription/sub-1',
            ],
            'cancel' => ['cancelSubscriptionRequest', ['sub-1'], 'POST', '/api/v3/payment-subscription/sub-1/cancel'],
            'reactivate' => [
                'reactivateSubscriptionRequest',
                ['sub-1'],
                'POST',
                '/api/v3/payment-subscription/sub-1/reactivate',
            ],
            'history' => [
                'historySubscriptionRequest',
                ['sub-1'],
                'GET',
                '/api/v3/payment-subscription/sub-1/history',
            ],
        ];
    }

    /**
     * @dataProvider requestProvider
     *
     * @param string $clientMethod
     * @param array  $args
     * @param string $httpMethod
     * @param string $urlSuffix
     */
    public function testRequest($clientMethod, array $args, $httpMethod, $urlSuffix)
    {
        $result = call_user_func_array([$this->client, $clientMethod], $args);

        $this->assertNotEmpty($result);
        $this->assertSentRequest($httpMethod, $urlSuffix);
        $expected = array(
            'listSubscriptionsRequest' => ListSubscriptionsResponse::class,
            'historySubscriptionRequest' => SubscriptionHistoryResponse::class,
        );
        $this->assertInstanceOf(
            $expected[$clientMethod] ?? SubscriptionResponse::class,
            $this->sentRequest->getResponseEntity()
        );
    }

    /**
     * Update sends only collection and recurring as the JSON body.
     */
    public function testUpdateSendsSubscriptionBody()
    {
        $subscription = new UpdateSubscriptionRequest(array(
            'collection' => 'automatic',
            'recurring' => array(
                'interval_unit' => 'week',
                'interval_count' => 2,
            ),
        ));

        $this->client->updateSubscriptionRequest('sub-1', $subscription);

        $this->assertSentRequest('POST', '/api/v3/payment-subscription/sub-1');
        $this->assertSame('application/json', trim($this->sentRequest->getHeaders()['Content-Type']));
        $this->assertSame(
            array(
                'collection' => 'automatic',
                'recurring' => array(
                    'interval_unit' => 'week',
                    'interval_count' => 2,
                ),
            ),
            $this->sentRequest->getRequestEntity()->toArray()
        );
    }

    public function testListSendsFilterAsQueryString()
    {
        $filter = new ListSubscriptionsRequest();
        $filter
            ->setLimit(20)
            ->setPage(2);

        $this->client->listSubscriptionsRequest($filter);

        $this->assertSentRequest('GET', '/api/v3/payment-subscription/list?limit=20&page=2');
        $this->assertSame(array(), $this->sentRequest->toArray());
    }

    public function testListWithoutFilterHasNoQueryString()
    {
        $this->client->listSubscriptionsRequest(new ListSubscriptionsRequest());

        $this->assertSentRequest('GET', '/api/v3/payment-subscription/list');
    }

    public function testUpdateSendsAllDocumentedFields()
    {
        $subscription = new UpdateSubscriptionRequest(array(
            'status' => SubscriptionEnum::STATUS_ACTIVE,
            'mode' => SubscriptionEnum::MODE_RECURRING,
            'mandate_id' => 'mandate-1',
            'metadata' => array('orderId' => '42'),
        ));

        $this->client->updateSubscriptionRequest('sub-1', $subscription, 'key-1');

        $this->assertSame('key-1', trim($this->sentRequest->getHeaders()['idempotency-key']));
        $this->assertSame(
            '{"status":"active","mode":"recurring","mandate_id":"mandate-1","metadata":{"orderId":"42"}}',
            json_encode($this->sentRequest->toArray())
        );
    }

    /**
     * @return array
     */
    public static function idempotencyProvider()
    {
        return array(
            'update' => array('updateSubscriptionRequest', array('sub-1', new UpdateSubscriptionRequest(), 'key-1')),
            'cancel' => array('cancelSubscriptionRequest', array('sub-1', 'key-1')),
            'reactivate' => array('reactivateSubscriptionRequest', array('sub-1', null, 'key-1')),
        );
    }

    /**
     * @dataProvider idempotencyProvider
     *
     * @param string $clientMethod
     * @param array  $args
     */
    public function testIdempotencyHeader($clientMethod, array $args)
    {
        call_user_func_array(array($this->client, $clientMethod), $args);

        $this->assertSame('key-1', trim($this->sentRequest->getHeaders()['idempotency-key']));
    }

    public function testNoIdempotencyHeaderByDefault()
    {
        $this->client->cancelSubscriptionRequest('sub-1');

        $this->assertArrayNotHasKey('idempotency-key', $this->sentRequest->getHeaders());
    }

    public function testReactivateSendsStartDate()
    {
        $reactivate = new ReactivateSubscriptionRequest();
        $reactivate->setStartDate('2026-12-01T00:00:00.000Z');

        $this->client->reactivateSubscriptionRequest('sub-1', $reactivate);

        $this->assertSentRequest('POST', '/api/v3/payment-subscription/sub-1/reactivate');
        $this->assertSame(array('start_date' => '2026-12-01T00:00:00.000Z'), $this->sentRequest->toArray());
    }
}
