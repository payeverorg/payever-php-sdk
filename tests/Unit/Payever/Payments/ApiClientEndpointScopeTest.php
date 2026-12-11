<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Payments\B2BApiClient;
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
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\POSApiClient;
use Payever\Sdk\Payments\SettlementReportApiClient;
use Payever\Sdk\Payments\SubscriptionsApiClient;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingTokenStorage;
use PHPUnit\Framework\TestCase;

/**
 * Every endpoint sends the token of its own scope (each scope has a different stored token here),
 * and public endpoints send none. No network access.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
 */
class ApiClientEndpointScopeTest extends TestCase
{
    private const CREATE = OauthTokenInterface::SCOPE_CREATE_PAYMENT;
    private const INFO = OauthTokenInterface::SCOPE_PAYMENT_INFO;
    private const ACTIONS = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS;

    /** @var RecordingConnection */
    private $connection;

    protected function setUp(): void
    {
        $this->connection = new RecordingConnection(new ClientConfiguration('client-id', 'client-secret', 'business-uuid'));
        $this->connection->executeQueue[] = new Response();
        $this->connection->fetchQueue[] = 'raw-content';
    }

    /**
     * @dataProvider endpointDataProvider
     *
     * @param string      $clientClass
     * @param string      $method
     * @param array       $args
     * @param string|null $scope Expected token scope, or null for public endpoints.
     */
    public function testEndpointSendsTokenOfItsScope(string $clientClass, string $method, array $args, ?string $scope)
    {
        call_user_func_array([new $clientClass($this->connection), $method], $args);

        $requests = array_merge($this->connection->executed, $this->connection->fetched);
        $this->assertCount(1, $requests, 'only the endpoint request is sent');
        $this->assertSame([$scope], $this->connection->scopes);
    }

    /**
     * @return array
     */
    public static function endpointDataProvider(): array
    {
        return [
            // PaymentsApiClient
            [PaymentsApiClient::class, 'createPaymentRequest', [new CreatePaymentRequest()], self::CREATE],
            [PaymentsApiClient::class, 'submitPaymentRequest', [new SubmitPaymentRequest()], self::CREATE],
            [PaymentsApiClient::class, 'riskPaymentRequest', ['santander'], self::CREATE],
            [PaymentsApiClient::class, 'termsPaymentRequest', ['variant', new TermsPaymentRequest()], self::CREATE],
            [PaymentsApiClient::class, 'retrievePaymentRequest', ['pay'], self::INFO],
            [PaymentsApiClient::class, 'listPaymentsRequest', [new ListPaymentsRequest()], self::ACTIONS],
            [PaymentsApiClient::class, 'refundPaymentRequest', ['pay', 1.0], self::ACTIONS],
            [PaymentsApiClient::class, 'refundItemsPaymentRequest', ['pay', []], self::ACTIONS],
            [PaymentsApiClient::class, 'editPaymentRequest', ['pay', new EditPaymentRequest()], self::ACTIONS],
            [
                PaymentsApiClient::class,
                'authorizePaymentRequest',
                ['pay', new AuthorizePaymentRequest()],
                self::ACTIONS,
            ],
            [PaymentsApiClient::class, 'remindPaymentRequest', ['pay'], self::ACTIONS],
            [PaymentsApiClient::class, 'collectPaymentsRequest', ['pay'], self::ACTIONS],
            [PaymentsApiClient::class, 'latePaymentsRequest', ['pay'], self::ACTIONS],
            [
                PaymentsApiClient::class,
                'shippingGoodsPaymentRequest',
                ['pay', new ShippingGoodsPaymentRequest()],
                self::ACTIONS,
            ],
            [PaymentsApiClient::class, 'cancelPaymentRequest', ['pay'], self::ACTIONS],
            [PaymentsApiClient::class, 'cancelItemsPaymentRequest', ['pay', []], self::ACTIONS],
            [PaymentsApiClient::class, 'retrieveApiCallRequest', ['call'], self::ACTIONS],
            [PaymentsApiClient::class, 'listPaymentOptionsRequest', [], self::INFO],
            [PaymentsApiClient::class, 'listPaymentOptionsWithVariantsRequest', [], self::INFO],
            [PaymentsApiClient::class, 'listPaymentRatesRequest', ['variant', 100.0], self::INFO],
            [PaymentsApiClient::class, 'paymentSettingsRequest', [], self::INFO],
            [PaymentsApiClient::class, 'getTransactionRequest', ['pay'], self::ACTIONS],
            // B2BApiClient
            [B2BApiClient::class, 'companySearchRequest', [new CompanySearchRequest()], self::CREATE],
            [B2BApiClient::class, 'companyCreditRequest', [new CompanyCreditRequest()], self::CREATE],
            [B2BApiClient::class, 'settlePaymentRequest', ['pay'], self::ACTIONS],
            [B2BApiClient::class, 'invoicePaymentRequest', ['pay', 1.0], self::ACTIONS],
            [B2BApiClient::class, 'claimPaymentRequest', ['pay', new ClaimPaymentRequest()], self::ACTIONS],
            [B2BApiClient::class, 'claimUploadPaymentRequest', ['pay', new ClaimUploadPaymentRequest()], self::ACTIONS],
            // POSApiClient
            [POSApiClient::class, 'verifyPaymentRequest', ['pay', new VerifyPaymentRequest()], self::ACTIONS],
            [POSApiClient::class, 'updateReferenceRequest', ['pay', 'ref'], self::ACTIONS],
            // SettlementReportApiClient
            [SettlementReportApiClient::class, 'createSettlementReport', [[], []], self::INFO],
            [SettlementReportApiClient::class, 'retrieveSettlementReportByReference', ['ref', [], []], self::INFO],
            [SettlementReportApiClient::class, 'retrieveSettlementReport', ['report'], self::INFO],
            [SettlementReportApiClient::class, 'retrieveSettlementReportContents', ['report'], self::INFO],
            // SubscriptionsApiClient
            [SubscriptionsApiClient::class, 'listSubscriptionsRequest', [], self::CREATE],
            [SubscriptionsApiClient::class, 'retrieveSubscriptionRequest', ['sub'], self::CREATE],
            [
                SubscriptionsApiClient::class,
                'updateSubscriptionRequest',
                ['sub', new UpdateSubscriptionRequest()],
                self::CREATE,
            ],
            [SubscriptionsApiClient::class, 'cancelSubscriptionRequest', ['sub'], self::CREATE],
            [SubscriptionsApiClient::class, 'reactivateSubscriptionRequest', ['sub'], self::CREATE],
            [SubscriptionsApiClient::class, 'historySubscriptionRequest', ['sub'], self::CREATE],
            // CommonApiClient
            [CommonApiClient::class, 'getCurrenciesRequest', ['de'], null],
            [CommonApiClient::class, 'listChannelSetsRequest', ['biz'], self::INFO],
        ];
    }

    /**
     * The settings endpoint answers 403 without a token (verified on sandbox). After a 403 the request is
     * retried once with a new payment_info token, and tokens of other scopes are kept.
     */
    public function testPaymentSettingsRetriesWithNewPaymentInfoTokenAfter403()
    {
        $sender = new QueueTransport();
        $client = $this->createClient(PaymentsApiClient::class, $sender, $tokens);
        $sender->respond(403, '{"error":"forbidden"}')->respondToken('fresh-info', self::INFO)->respond();

        $client->paymentSettingsRequest();

        $this->assertCount(3, $sender->sent);
        $this->assertSame('Bearer token-of-' . self::INFO, $sender->sent[0]->getHeaders()['Authorization']);
        $this->assertSame(self::INFO, $sender->sentForm(1)['scope']);
        $this->assertSame($sender->sent[0]->getUrl(), $sender->sent[2]->getUrl());
        $this->assertSame('Bearer fresh-info', $sender->sent[2]->getHeaders()['Authorization']);
        $hash = $client->getConfiguration()->getHash();
        $accessToken = function (string $scope) use ($tokens, $hash) {
            return $tokens->storedToken(md5($hash . $scope))->getAccessToken();
        };
        $this->assertSame('fresh-info', $accessToken(self::INFO));
        $this->assertSame('token-of-' . self::ACTIONS, $accessToken(self::ACTIONS));
        $this->assertSame('token-of-' . self::CREATE, $accessToken(self::CREATE));
    }

    public function testDownloadContractPutsCreatePaymentTokenInUrl()
    {
        (new POSApiClient($this->connection))->downloadContractRequest('santander_pos', 'pay', '/tmp/contract.pdf');

        $this->assertSame([], $this->connection->executed);
        $this->assertSame([self::CREATE], $this->connection->tokenScopes);
        $this->assertCount(1, $this->connection->downloaded);
        $this->assertStringEndsWith('?token=test-token', $this->connection->downloaded[0][0]);
    }

    /**
     * Creates a client with a real connection over the transport and a stored token of every scope.
     *
     * @param string                     $clientClass
     * @param QueueTransport             $sender
     * @param RecordingTokenStorage|null $tokens Set to the token storage of the connection.
     *
     * @return ApiClient
     */
    private function createClient(string $clientClass, QueueTransport $sender, ?RecordingTokenStorage &$tokens = null)
    {
        $configuration = new ClientConfiguration('client-id', 'client-secret', 'business-uuid');
        $tokens = new RecordingTokenStorage();
        foreach ([self::CREATE, self::INFO, self::ACTIONS] as $scope) {
            $token = new OauthToken();
            $token->setAccessToken('token-of-' . $scope)
                ->setRefreshToken('refresh')
                ->setScope($scope)
                ->setUpdatedAt(time());
            $tokens->storeToken(md5($configuration->getHash() . $scope), $token);
        }

        return new $clientClass(new Connection($configuration, $tokens, null, $sender));
    }
}
