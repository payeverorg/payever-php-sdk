<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

/**
 * Edit payment request (SDKPPAY-65) as adapted in php-sdk, with a PaymentResponse and an idempotency header.
 *
 * @see \Payever\Sdk\Payments\PaymentsApiClient::editPaymentRequest()
 */
class EditPaymentRequestTest extends AbstractApiClientTestCase
{
    /** @var PaymentsApiClient */
    private $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new PaymentsApiClient($this->connection);
    }

    public function testEditPaymentRequest()
    {
        $editRequest = new EditPaymentRequest();
        $editRequest
            ->setAmount(600)
            ->setReferenceExtra('extra')
            ->setReferenceCustomer('customer');

        $result = $this->client->editPaymentRequest('payment-id', $editRequest, 'unique-id');

        $this->assertNotEmpty($result);
        $this->assertSentRequest('POST', '/api/payment/edit/payment-id');
        $this->assertSame($editRequest, $this->sentRequest->getRequestEntity());
        $this->assertInstanceOf(PaymentResponse::class, $this->sentRequest->getResponseEntity());
        $this->assertEquals('unique-id', $this->sentRequest->getHeaders()[RequestBuilder::IDEMPOTENCY_HEADER]);
    }

    public function testEditPaymentRequestWithoutIdempotencyKey()
    {
        $this->client->editPaymentRequest('payment-id', new EditPaymentRequest(['amount' => 1]));

        $this->assertArrayNotHasKey(RequestBuilder::IDEMPOTENCY_HEADER, $this->sentRequest->getHeaders());
    }
}
