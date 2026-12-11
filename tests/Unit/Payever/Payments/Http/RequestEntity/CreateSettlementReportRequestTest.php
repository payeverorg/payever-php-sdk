<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest
 */
class CreateSettlementReportRequestTest extends TestCase
{
    public function testValidRequest()
    {
        $request = new CreateSettlementReportRequest();
        $request
            ->setFilter(array('currency' => 'EUR', 'payment_methods' => array('paypal')))
            ->setFields(array(array('field' => 'transaction_id')))
            ->setFormat(Format::CSV);

        $this->assertTrue($request->isValid());

        $data = $request->toArray();
        $this->assertEquals('csv', $data['format']);
        $this->assertEquals('EUR', $data['filter']['currency']);
        $this->assertEquals(array(array('name' => 'paypal')), $data['filter']['payment_methods']);
        $this->assertEquals('transaction_id', $data['fields'][0]['field']);
    }

    public function testInvalidWithoutRequiredValues()
    {
        $this->assertFalse((new CreateSettlementReportRequest())->isValid());

        $request = new CreateSettlementReportRequest();
        $request
            ->setFilter(array('currency' => 'EUR'))
            ->setFields(array(array('alias' => 'no-field')))
            ->setFormat(Format::JSON);

        $this->assertFalse($request->isValid());
    }
}
