<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Http\Client\RequestEncoder;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Engine;
use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimUploadPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanyCreditResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CreatePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsWithVariantsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentRatesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentSettingsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrievePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubmitPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\TermsPaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\POSApiClient;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use PHPUnit\Framework\TestCase;

/**
 * What each Payments, B2B and POS endpoint hands to the HTTP layer: method, URL, headers, body and
 * response entity. The body is checked as the encoder puts it on the wire. Bodies the client builds
 * itself are compared with exact JSON, and entities the caller passes must be sent unchanged.
 * Token scopes are covered by ApiClientEndpointScopeTest. No network access.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
 */
class ApiClientRequestContractTest extends TestCase
{
    private const BASE = 'https://sandbox.example.test/';
    private const JSON = ['Content-Type' => 'application/json'];
    private const USER_AGENT = 'payever PHP SDK v' . Engine::SDK_VERSION . ' / cURL client';
    private const IDEMPOTENCY = RequestBuilder::IDEMPOTENCY_HEADER;

    /**
     * @dataProvider endpointDataProvider
     *
     * @param string      $clientClass
     * @param callable    $call            Calls the endpoint and returns the entity passed by the caller, if any.
     * @param string      $method
     * @param string      $path            Path and query after the base URL.
     * @param array       $headers         All headers the client sets.
     * @param mixed       $body            Exact encoded body: a JSON string, an array for a POST without
     *                                     Content-Type (sent as a form), or null for GET and when the caller's
     *                                     entity is sent unchanged.
     * @param string      $responseEntity
     */
    public function testEndpointSendsExpectedRequest(
        string $clientClass,
        callable $call,
        string $method,
        string $path,
        array $headers,
        $body,
        string $responseEntity
    ) {
        $connection = $this->createConnection();
        $passedEntity = $call(new $clientClass($connection));

        $this->assertCount(1, $connection->executed, 'only the endpoint request is sent');
        /** @var Request $request */
        $request = $connection->executed[0];

        $this->assertSame($method, $request->getMethod());
        $this->assertSame(['User-agent' => self::USER_AGENT] + $headers, $request->getHeaders());
        $this->assertInstanceOf($responseEntity, $request->getResponseEntity());

        if ($passedEntity instanceof RequestEntity) {
            $this->assertSame($passedEntity, $request->getRequestEntity(), 'the caller entity is sent unchanged');
            $this->assertSame(self::BASE . $path, $request->getUrl());

            return;
        }

        $httpRequest = (new RequestEncoder())->encode($request);
        $this->assertSame(self::BASE . $path, $httpRequest->getUrl());
        $this->assertSame($body, $httpRequest->getBody());
    }

    /**
     * @return array
     */
    public static function endpointDataProvider(): array
    {
        $items = function () {
            return [
                (new PaymentItemEntity())->setIdentifier('sku-1')->setName('Item')->setPrice(10.5)->setQuantity(2),
            ];
        };
        $itemsJson = '"payment_items":[{"name":"Item","identifier":"sku-1","price":10.5,"quantity":2}]';
        $refund = PaymentResponse::class;

        return [
            // PaymentsApiClient
            'create payment' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->createPaymentRequest($entity = new CreatePaymentRequest());

                    return $entity;
                },
                'POST', 'api/v3/payment', self::JSON, null, CreatePaymentResponse::class,
            ],
            'submit payment' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->submitPaymentRequest($entity = new SubmitPaymentRequest());

                    return $entity;
                },
                'POST', 'api/v3/payment/submit', self::JSON, null, SubmitPaymentResponse::class,
            ],
            'risk' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->riskPaymentRequest('santander_invoice_de');
                },
                'POST', 'api/v2/payment/risk/santander_invoice_de', [], [], RiskPaymentResponse::class,
            ],
            'terms' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->termsPaymentRequest('variant-1', $entity = new TermsPaymentRequest());

                    return $entity;
                },
                'POST', 'api/payment/terms/variant-1', self::JSON, null, TermsPaymentResponse::class,
            ],
            'terms without entity' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->termsPaymentRequest('variant-1');
                },
                'POST', 'api/payment/terms/variant-1', self::JSON, '[]', TermsPaymentResponse::class,
            ],
            'retrieve payment' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->retrievePaymentRequest('pay-1');
                },
                'GET', 'api/payment/pay-1', [], null, RetrievePaymentResponse::class,
            ],
            'list payments with filter in query' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentsRequest((new ListPaymentsRequest())->setLimit(5));
                },
                'GET', 'api/payment?limit=5', [], null, ListPaymentsResponse::class,
            ],
            'list payments without entity' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentsRequest();
                },
                'GET', 'api/payment', [], null, ListPaymentsResponse::class,
            ],
            'refund amount' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->refundPaymentRequest('pay-1', 10.5, 'key-1');
                },
                'POST', 'api/payment/refund/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"amount":10.5}', $refund,
            ],
            'refund without amount or key' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->refundPaymentRequest('pay-1');
                },
                'POST', 'api/payment/refund/pay-1', self::JSON, '[]', $refund,
            ],
            'refund items' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) use ($items) {
                    $client->refundItemsPaymentRequest('pay-1', $items(), 4.95, 'key-1');
                },
                'POST', 'api/payment/refund/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"delivery_fee":4.95,' . $itemsJson . '}', $refund,
            ],
            'refund items given as arrays' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->refundItemsPaymentRequest('pay-1', [
                        ['identifier' => 'sku-1', 'name' => 'Item', 'price' => 10.5, 'quantity' => 2],
                    ]);
                },
                'POST', 'api/payment/refund/pay-1', self::JSON, '{' . $itemsJson . '}', $refund,
            ],
            'edit' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->editPaymentRequest('pay-1', $entity = new EditPaymentRequest(), 'key-1');

                    return $entity;
                },
                'POST', 'api/payment/edit/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'], null, $refund,
            ],
            'authorize' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->authorizePaymentRequest('pay-1', $entity = new AuthorizePaymentRequest());

                    return $entity;
                },
                'POST', 'api/payment/authorize/pay-1', self::JSON, null, PaymentCallResponse::class,
            ],
            'authorize without entity' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->authorizePaymentRequest('pay-1');
                },
                'POST', 'api/payment/authorize/pay-1', self::JSON, '[]', PaymentCallResponse::class,
            ],
            'remind' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->remindPaymentRequest('pay-1');
                },
                'POST', 'api/payment/remind/pay-1', [], [], PaymentCallResponse::class,
            ],
            'collect' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->collectPaymentsRequest('pay-1');
                },
                'POST', 'api/payment/collect/pay-1', [], [], PaymentCallResponse::class,
            ],
            'late payment' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->latePaymentsRequest('pay-1');
                },
                'POST', 'api/payment/late-payment/pay-1', [], [], PaymentCallResponse::class,
            ],
            'shipping goods' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->shippingGoodsPaymentRequest('pay-1', $entity = new ShippingGoodsPaymentRequest(), 'key-1');

                    return $entity;
                },
                'POST', 'api/payment/shipping-goods/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'], null, $refund,
            ],
            'shipping goods without entity' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->shippingGoodsPaymentRequest('pay-1');
                },
                'POST', 'api/payment/shipping-goods/pay-1', self::JSON, '[]', $refund,
            ],
            'cancel amount' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->cancelPaymentRequest('pay-1', 10.5, 'key-1');
                },
                'POST', 'api/payment/cancel/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"amount":10.5}', $refund,
            ],
            'cancel items' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) use ($items) {
                    $client->cancelItemsPaymentRequest('pay-1', $items(), 4.95, 'key-1');
                },
                'POST', 'api/payment/cancel/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"delivery_fee":4.95,' . $itemsJson . '}', $refund,
            ],
            'retrieve api call' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->retrieveApiCallRequest('call-1');
                },
                'GET', 'api/call-1', [], null, RetrieveApiCallResponse::class,
            ],
            'list payment options' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentOptionsRequest(['_locale' => 'de', 'currency' => 'EUR'], 'biz-1', 'shopware');
                },
                'GET', 'api/shop/biz-1/payment-options/shopware?_locale=de&currency=EUR', [], null,
                ListPaymentOptionsResponse::class,
            ],
            'list payment options with variants' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentOptionsWithVariantsRequest([], 'biz-1', 'shopware');
                },
                'GET', 'api/shop/biz-1/payment-options/variants/shopware', [], null,
                ListPaymentOptionsWithVariantsResponse::class,
            ],
            'list payment rates' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->listPaymentRatesRequest('variant-1', 1000.0, 100.0);
                },
                'GET', 'api/payment/variant-1/rates?amount=1000&downpayment=100', [], null,
                ListPaymentRatesResponse::class,
            ],
            'payment settings' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->paymentSettingsRequest('biz-1', 'shopware');
                },
                'GET', 'api/shop/biz-1/settings/shopware', [], null, PaymentSettingsResponse::class,
            ],
            'transaction' => [
                PaymentsApiClient::class,
                function (PaymentsApiClient $client) {
                    $client->getTransactionRequest('pay-1');
                },
                'GET', 'api/rest/v1/transactions/pay-1', [], null, GetTransactionResponse::class,
            ],
            // B2BApiClient
            'company search' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->companySearchRequest($entity = new CompanySearchRequest());

                    return $entity;
                },
                'POST', 'api/b2b/search', self::JSON, null, CompanySearchResponse::class,
            ],
            'company credit' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->companyCreditRequest($entity = new CompanyCreditRequest());

                    return $entity;
                },
                'POST', 'api/b2b/search/credit', self::JSON, null, CompanyCreditResponse::class,
            ],
            'settle' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->settlePaymentRequest('pay-1', 'key-1');
                },
                'POST', 'api/payment/settle/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'], '[]', $refund,
            ],
            'invoice amount' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->invoicePaymentRequest('pay-1', 10.5, 'key-1');
                },
                'POST', 'api/payment/invoice/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"amount":10.5}', $refund,
            ],
            'claim' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->claimPaymentRequest('pay-1', $entity = new ClaimPaymentRequest());

                    return $entity;
                },
                'POST', 'api/payment/claim/pay-1', self::JSON, null, $refund,
            ],
            'claim upload' => [
                B2BApiClient::class,
                function (B2BApiClient $client) {
                    $client->claimUploadPaymentRequest('pay-1', $entity = new ClaimUploadPaymentRequest());

                    return $entity;
                },
                'POST', 'api/payment/claim-upload/pay-1', self::JSON, null, $refund,
            ],
            // POSApiClient
            'verify' => [
                POSApiClient::class,
                function (POSApiClient $client) {
                    $client->verifyPaymentRequest('pay-1', $entity = new VerifyPaymentRequest());

                    return $entity;
                },
                'POST', 'api/payment/verify/pay-1', self::JSON, null, $refund,
            ],
            'update reference' => [
                POSApiClient::class,
                function (POSApiClient $client) {
                    $client->updateReferenceRequest('pay-1', 'order-100', 'key-1');
                },
                'POST', 'api/payment/edit/pay-1', self::JSON + [self::IDEMPOTENCY => 'key-1'],
                '{"reference":"order-100"}', $refund,
            ],
        ];
    }

    /**
     * An empty unique identifier must not send an empty idempotency header.
     */
    public function testEmptyUniqueIdentifierSendsNoIdempotencyHeader()
    {
        $connection = $this->createConnection();

        (new PaymentsApiClient($connection))->refundPaymentRequest('pay-1', 1.0, '');

        $this->assertArrayNotHasKey(self::IDEMPOTENCY, $connection->executed[0]->getHeaders());
    }

    /**
     * @return RecordingConnection
     */
    private function createConnection(): RecordingConnection
    {
        $configuration = new ClientConfiguration('client-id', 'client-secret', 'business-uuid');
        $configuration
            ->setApiMode(ClientConfiguration::API_MODE_SANDBOX)
            ->setCustomSandboxUrl(self::BASE);

        $connection = new RecordingConnection($configuration);
        $connection->executeQueue[] = new Response();

        return $connection;
    }
}
