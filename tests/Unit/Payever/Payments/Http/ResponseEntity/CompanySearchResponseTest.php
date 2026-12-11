<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\ResponseEntity;

use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\CompanySearchResult;
use PHPUnit\Framework\TestCase;

/**
 * The company search returns one company or a list of companies.
 *
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse
 */
class CompanySearchResponseTest extends TestCase
{
    public function testListFromApi()
    {
        $response = new CompanySearchResponse();
        $response->load(json_decode('[{"id":"1","name":"A"},{"id":"2","name":"B"}]'));

        $result = $response->getResult();
        $this->assertCount(2, $result);
        $this->assertContainsOnlyInstancesOf(CompanySearchResult::class, $result);
        $this->assertSame('B', $result[1]->getName());
    }

    public function testSingleCompanyFromApi()
    {
        $response = new CompanySearchResponse();
        $response->load(json_decode('{"id":"x","name":"ACME"}'));

        $this->assertInstanceOf(CompanySearchResult::class, $response->getResult());
        $this->assertSame('ACME', $response->getResult()->getName());
    }

    public function testEmptyListGivesEmptyList()
    {
        $response = new CompanySearchResponse();
        $response->setResult(array());

        $this->assertSame(array(), $response->getResult());
    }

    public function testNullGivesNull()
    {
        $response = new CompanySearchResponse();
        $response->setResult(null);

        $this->assertNull($response->getResult());
    }
}
