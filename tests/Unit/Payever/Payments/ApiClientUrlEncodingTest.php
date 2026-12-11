<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\POSApiClient;
use Payever\Sdk\Payments\SettlementReportApiClient;
use Payever\Sdk\Payments\SubscriptionsApiClient;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use PHPUnit\Framework\TestCase;

/**
 * Path parameters must be URL-encoded so that an ID can never select another endpoint.
 * Calls the real endpoints and checks the URL passed to the HTTP client. No network access.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class ApiClientUrlEncodingTest extends TestCase
{
    const BASE = 'https://sandbox.example.test/';

    /** @var RecordingConnection */
    private $connection;

    /**
     * @dataProvider urlDataProvider
     *
     * @param string   $clientClass
     * @param callable $call         Calls the endpoint on the client.
     * @param string   $expectedPath
     */
    public function testUrlParametersAreEncoded($clientClass, callable $call, $expectedPath)
    {
        $client = $this->createClient($clientClass);
        $this->connection->executeQueue[] = new Response();
        $this->connection->fetchQueue[] = 'raw-content';

        $call($client);

        $this->assertSame(self::BASE . $expectedPath, $this->sentUrl());
    }

    /**
     * @return array
     */
    public static function urlDataProvider()
    {
        $evil = '../../oauth/v2/token?x=#';
        $encoded = '..%2F..%2Foauth%2Fv2%2Ftoken%3Fx%3D%23';

        return array(
            'retrieve payment' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) use ($evil) {
                    $client->retrievePaymentRequest($evil);
                },
                'api/payment/' . $encoded,
            ),
            'refund payment' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) use ($evil) {
                    $client->refundPaymentRequest($evil, 10.0);
                },
                'api/payment/refund/' . $encoded,
            ),
            'retrieve api call' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->retrieveApiCallRequest('payment/x');
                },
                'api/payment%2Fx',
            ),
            'list payment options' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentOptionsRequest(array('_locale' => 'de'), 'biz/x', 'chan nel');
                },
                'api/shop/biz%2Fx/payment-options/chan%20nel?_locale=de',
            ),
            'list payment options with variants' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentOptionsWithVariantsRequest(array('_locale' => 'de'), 'biz/x', 'chan nel');
                },
                'api/shop/biz%2Fx/payment-options/variants/chan%20nel?_locale=de',
            ),
            'list payment rates' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentRatesRequest('var/1', 100.5, 10.0);
                },
                'api/payment/var%2F1/rates?amount=100.5&downpayment=10',
            ),
            'payment settings' => array(
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->paymentSettingsRequest('biz/x', 'chan nel');
                },
                'api/shop/biz%2Fx/settings/chan%20nel',
            ),
            'settle payment' => array(
                B2BApiClient::class,
                function (B2BApiClient $client) use ($evil) {
                    $client->settlePaymentRequest($evil);
                },
                'api/payment/settle/' . $encoded,
            ),
            'cancel subscription' => array(
                SubscriptionsApiClient::class,
                function (SubscriptionsApiClient $client) {
                    $client->cancelSubscriptionRequest('a/b');
                },
                'api/v3/payment-subscription/a%2Fb/cancel',
            ),
            'download contract' => array(
                POSApiClient::class,
                function (POSApiClient $client) {
                    $client->downloadContractRequest('santander_pos', 'pay/1', '/tmp/contract.pdf');
                },
                'santander_pos/download-contract/pay%2F1?token=tok%2Ben%2F%3D',
            ),
            'settlement report contents' => array(
                SettlementReportApiClient::class,
                function (SettlementReportApiClient $client) {
                    $client->retrieveSettlementReportContents('rep/1');
                },
                'api/settlement/report/rep%2F1',
            ),
            'list channel sets' => array(
                CommonApiClient::class,
                function (CommonApiClient $client) {
                    $client->listChannelSetsRequest('biz/x');
                },
                'api/shop/oauth/biz%2Fx/channel-sets',
            ),
            'currencies' => array(
                CommonApiClient::class,
                function (CommonApiClient $client) {
                    $client->getCurrenciesRequest('de&x=1');
                },
                'api/rest/v1/currency?_locale=de%26x%3D1',
            ),
        );
    }

    public function testRequestWithDotDotPaymentIdIsRejectedBeforeAnyHttpCall()
    {
        $client = $this->createClient(PaymentsApiClient::class);

        try {
            $client->refundPaymentRequest('..', 10.0);
            $this->fail('InvalidArgumentException expected');
        } catch (\InvalidArgumentException $exception) {
            $this->assertSame(array(), $this->connection->executed);
        }
    }

    public function testSettlementReportUrlWorksWithPercentInBaseUrl()
    {
        $client = $this->createClient(SettlementReportApiClient::class, 'https://proxy.example.test/a%20b/');
        $this->connection->fetchQueue[] = 'raw-content';

        $client->retrieveSettlementReportContents('rep-1');

        $this->assertSame('https://proxy.example.test/a%20b/api/settlement/report/rep-1', $this->sentUrl());
    }

    /**
     * Creates a client with a recording connection whose tokens are 'tok+en/='.
     *
     * @param string $clientClass
     * @param string $baseUrl
     *
     * @return ApiClient
     */
    private function createClient($clientClass, $baseUrl = self::BASE)
    {
        $configuration = new ClientConfiguration('client-id', 'client-secret', 'business-uuid');
        $configuration
            ->setApiMode(ClientConfiguration::API_MODE_SANDBOX)
            ->setCustomSandboxUrl($baseUrl);

        $this->connection = new RecordingConnection($configuration);
        $this->connection->accessToken = 'tok+en/=';

        return new $clientClass($this->connection);
    }

    /**
     * @return string The URL of the only request (or download) handed to the connection.
     */
    private function sentUrl()
    {
        $urls = array();
        foreach (array_merge($this->connection->executed, $this->connection->fetched) as $request) {
            $urls[] = $request->getUrl();
        }
        foreach ($this->connection->downloaded as $download) {
            $urls[] = $download[0];
        }
        $this->assertCount(1, $urls);

        return $urls[0];
    }
}
