<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\Base\ApiClientInterface;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Payments\Base\PaymentsApiClientInterface;
use Payever\Sdk\Payments\Base\SettlementReportApiClientInterface;
use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Enum\Settlement\OperationType;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FieldEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter\PaymentMethodEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use Payever\Sdk\Payments\SettlementReportApiClient;

/**
 * @see \Payever\Sdk\Payments\SettlementReportApiClient
 */
class SettlementReportApiClientTest extends AbstractApiClientTestCase
{
    /** @var SettlementReportApiClient */
    private $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = new SettlementReportApiClient($this->connection);
    }

    public function testImplementsInterface()
    {
        $this->assertInstanceOf(SettlementReportApiClientInterface::class, $this->client);
        $this->assertInstanceOf(ApiClientInterface::class, $this->client);
        $this->assertNotInstanceOf(PaymentsApiClientInterface::class, $this->client);
    }

    /**
     * @return array
     */
    private function getFilter()
    {
        return [
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-31',
            'currency' => 'EUR',
            'operation_type' => OperationType::PAID,
            'payment_methods' => ['paypal', 'stripe'],
        ];
    }

    public function testCreateSettlementReport()
    {
        $result = $this->client->createSettlementReport(
            $this->getFilter(),
            [['field' => 'transaction_id', 'alias' => 'id']]
        );

        $this->assertNotEmpty($result);
        $this->assertSentRequest('POST', '/api/v2/settlement/report');

        /** @var CreateSettlementReportRequest $entity */
        $entity = $this->sentRequest->getRequestEntity();
        $this->assertInstanceOf(CreateSettlementReportRequest::class, $entity);
        $this->assertEquals(Format::JSON, $entity->getFormat());
        $this->assertInstanceOf(FilterEntity::class, $entity->getFilter());
        $this->assertEquals('EUR', $entity->getFilter()->getCurrency());
        $this->assertContainsOnlyInstancesOf(PaymentMethodEntity::class, $entity->getFilter()->getPaymentMethods());
        $this->assertContainsOnlyInstancesOf(FieldEntity::class, $entity->getFields());
        $this->assertTrue($entity->isValid());
    }

    public function testCreateSettlementReportWithPagination()
    {
        $this->client->createSettlementReport($this->getFilter(), [], Format::JSON, 2, 50);

        $this->assertSentRequest('POST', '/api/v2/settlement/report?page=2&limit=50');
    }

    public function testCreateSettlementReportRejectsPaginationForNonJson()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->connection->expects($this->never())->method('send');

        $this->client->createSettlementReport($this->getFilter(), [], Format::CSV, 1);
    }

    public function testRetrieveSettlementReportByReference()
    {
        $result = $this->client->retrieveSettlementReportByReference('order-100', $this->getFilter(), []);

        $this->assertNotEmpty($result);
        $this->assertSentRequest('POST', '/api/v2/settlement/report/order-100');
    }

    public function testRetrieveSettlementReport()
    {
        $result = $this->client->retrieveSettlementReport('report-id');

        $this->assertNotEmpty($result);
        $this->assertSentRequest('GET', '/api/settlement/report/report-id');
    }

    public function testRetrieveSettlementReportContentsReturnsRawContent()
    {
        $this->connection->expects($this->never())->method('send');

        $result = $this->client->retrieveSettlementReportContents('report-id');

        $this->assertEquals('raw-content', $result);
        $this->assertSentRequest('GET', '/api/settlement/report/report-id');
    }

    /**
     * The connection handles the 403 retry (see ConnectionAuthorizationTest). Other errors reach the caller.
     */
    public function testRetrieveSettlementReportContentsRethrowsErrors()
    {
        $connection = $this->createMock(ConnectionInterface::class);
        $connection->method('getConfiguration')->willReturn($this->clientConfiguration);
        $connection->expects($this->once())
            ->method('fetch')
            ->willThrowException(new CommunicationException('Server error', 500));

        $client = new SettlementReportApiClient($connection);

        $this->expectException(CommunicationException::class);
        $client->retrieveSettlementReportContents('report-id');
    }
}
