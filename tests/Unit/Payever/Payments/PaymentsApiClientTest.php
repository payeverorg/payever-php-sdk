<?php

namespace Payever\Tests\Unit\Payever\Payments;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Enum\ChannelSet;
use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest;
use Payever\Sdk\Payments\PaymentsApiClient;

/**
 * Class PaymentsApiClientTest
 *
 * @see \Payever\Sdk\Payments\PaymentsApiClient
 */
class PaymentsApiClientTest extends TestCase
{
    /** @var (ClientConfiguration&MockObject)|\PHPUnit_Framework_MockObject_MockObject $clientConfiguration */
    private $clientConfiguration;

    /** @var ConnectionInterface&MockObject $connection */
    private $connection;

    /** @var PaymentsApiClient $paymentsApiClient */
    private $paymentsApiClient;

    /** @var RequestInterface|null $sentRequest */
    private $sentRequest;

    protected function setUp(): void
    {
        $this->clientConfiguration = $this->getMockBuilder(ClientConfiguration::class)
            ->disableOriginalConstructor()
            ->getMock();

        // Every endpoint of this client is authorized, so it is sent with a token scope.
        $this->connection = $this->createMock(ConnectionInterface::class);
        $this->connection->method('getConfiguration')->willReturn($this->clientConfiguration);
        $this->connection->expects($this->once())
            ->method('send')
            ->with($this->isInstanceOf(RequestInterface::class), $this->logicalNot($this->isNull()))
            ->willReturnCallback(function (RequestInterface $request) {
                $this->sentRequest = $request;

                return $this->createMock(Response::class);
            });

        $this->paymentsApiClient = new PaymentsApiClient($this->connection);
    }

    public function testSubmitPaymentRequestSendsGivenEntityUnchanged()
    {
        $this->clientConfiguration->method('getChannelSet')->willReturn(ChannelSet::CHANNEL_MAGENTO);
        $request = new SubmitPaymentRequest();

        $this->paymentsApiClient->submitPaymentRequest($request);

        $this->assertSame($request, $this->sentRequest->getRequestEntity());
        $this->assertNull($request->getChannel());
    }

    public function testAuthorizePaymentRequest()
    {
        $request = new AuthorizePaymentRequest();
        $request
            ->setCustomerId('customer-id')
            ->setInvoiceId('invoice-id')
            ->setInvoiceDate('2026-12-03');

        /** @var RequestInterface|null $sentRequest */
        $sentRequest = null;
        $connection = $this->createMock(ConnectionInterface::class);
        $connection->method('getConfiguration')->willReturn($this->clientConfiguration);
        $connection->expects($this->once())
            ->method('send')
            ->willReturnCallback(function (RequestInterface $request) use (&$sentRequest) {
                $sentRequest = $request;

                return $this->createMock(Response::class);
            });

        $result = (new PaymentsApiClient($connection))->authorizePaymentRequest('transaction-id', $request);
        $this->assertNotEmpty($result);

        $this->assertSame('POST', $sentRequest->getMethod());
        $this->assertStringEndsWith('api/payment/authorize/transaction-id', $sentRequest->getUrl());
        // The API reads JSON bodies only. Without this header the fields are sent as multipart and ignored.
        $this->assertSame('application/json', trim($sentRequest->getHeaders()['Content-Type']));
        $this->assertSame('customer-id', $sentRequest->toArray()['customer_id']);
        $this->assertSame('invoice-id', $sentRequest->toArray()['invoice_id']);

        // The mock from setUp() expects one send() on its own client.
        $this->paymentsApiClient->authorizePaymentRequest('transaction-id');
    }
}
