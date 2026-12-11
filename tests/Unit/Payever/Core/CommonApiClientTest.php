<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\ApiClientInterface;
use Payever\Sdk\Core\Base\CommonApiClientInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Core\Http\ResponseEntity\ListChannelSetsResponse;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use PHPUnit\Framework\TestCase;

/**
 * Covers the two endpoints of CommonApiClient (currencies, channel sets). No network access.
 *
 * @see \Payever\Sdk\Core\CommonApiClient
 */
class CommonApiClientTest extends TestCase
{
    /** @var RecordingConnection */
    private $connection;

    /** @var CommonApiClient */
    private $client;

    protected function setUp(): void
    {
        $this->connection = new RecordingConnection(
            new ClientConfiguration('test-client-id', 'test-client-secret', 'test-business-uuid')
        );
        $this->client = new CommonApiClient($this->connection);
    }

    public function testImplementsInterfaces()
    {
        $this->assertInstanceOf(CommonApiClientInterface::class, $this->client);
        $this->assertInstanceOf(ApiClientInterface::class, $this->client);
        $this->assertInstanceOf(ApiClient::class, $this->client);
    }

    /**
     * A public endpoint is sent without a token scope.
     */
    public function testGetCurrenciesRequest()
    {
        $expected = new Response();
        $this->connection->executeQueue[] = $expected;

        $this->assertSame($expected, $this->client->getCurrenciesRequest());

        $request = $this->connection->executed[0];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(CommonApiClient::URL_LIVE . 'api/rest/v1/currency', $request->getUrl());
        $this->assertInstanceOf(GetCurrenciesResponse::class, $request->getResponseEntity());
        $this->assertSame([null], $this->connection->scopes);
    }

    public function testGetCurrenciesRequestWithLocale()
    {
        $this->connection->executeQueue[] = new Response();

        $this->client->getCurrenciesRequest('de&x=1');

        $this->assertSame(
            CommonApiClient::URL_LIVE . 'api/rest/v1/currency?_locale=de%26x%3D1',
            $this->connection->executed[0]->getUrl()
        );
    }

    public function testListChannelSetsRequest()
    {
        $expected = new Response();
        $this->connection->executeQueue[] = $expected;

        $this->assertSame($expected, $this->client->listChannelSetsRequest('biz/x'));

        $request = $this->connection->executed[0];
        $this->assertCount(1, $this->connection->executed);
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            CommonApiClient::URL_LIVE . 'api/shop/oauth/biz%2Fx/channel-sets',
            $request->getUrl()
        );
        $this->assertSame([OauthTokenInterface::SCOPE_PAYMENT_INFO], $this->connection->scopes);
        $this->assertInstanceOf(ListChannelSetsResponse::class, $request->getResponseEntity());
    }

    public function testListChannelSetsRequestRejectsEmptyBusinessUuid()
    {
        try {
            $this->client->listChannelSetsRequest('');
            $this->fail('InvalidArgumentException expected');
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame('URL parameter businessUuid must not be empty', $exception->getMessage());
        }
        $this->assertSame([], $this->connection->executed, 'nothing is sent');
    }
}
