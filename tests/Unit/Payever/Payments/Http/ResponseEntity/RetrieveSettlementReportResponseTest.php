<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\ResponseEntity;

use Payever\Sdk\Payments\Http\MessageEntity\RetrieveSettlementReportResultEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveSettlementReportResponse;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\RetrieveSettlementReportResponse
 */
class RetrieveSettlementReportResponseTest extends TestCase
{
    public function testLoad()
    {
        $response = new RetrieveSettlementReportResponse(array(
            'limit' => 20,
            'page' => 1,
            'total' => 2,
            'total_pages' => 1,
            'result' => array(
                array('transaction_id' => 'trx-1', 'currency' => 'EUR', 'operation_type' => 'paid'),
                array('transaction_id' => 'trx-2', 'currency' => 'EUR', 'operation_type' => 'refund'),
            ),
        ));

        $this->assertEquals(2, $response->getTotal());
        $this->assertEquals(1, $response->getTotalPages());
        $this->assertCount(2, $response->getResult());
        $this->assertContainsOnlyInstancesOf(RetrieveSettlementReportResultEntity::class, $response->getResult());
        $this->assertEquals('trx-2', $response->getResult()[1]->getTransactionId());
        $this->assertEquals('refund', $response->getResult()[1]->getOperationType());
    }
}
