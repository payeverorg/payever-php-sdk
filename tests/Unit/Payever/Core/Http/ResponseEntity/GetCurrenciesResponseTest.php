<?php

namespace Payever\Tests\Unit\Payever\Core\Http\ResponseEntity;

use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Core\Http\ResponseEntity\Result\GetCurrenciesResult;
use Payever\Tests\Unit\Payever\Core\Http\AbstractResponseEntityTestCase;
use Payever\Tests\Unit\Payever\Core\Http\ResponseEntity\Result\GetCurrenciesResultTest;

/**
 * Class GetCurrenciesResponseTest
 *
 * @see \Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse
 */
class GetCurrenciesResponseTest extends AbstractResponseEntityTestCase
{
    /**
     * The API sends the currencies as a list.
     */
    public static function getScheme()
    {
        return array(
            'result' => array(GetCurrenciesResultTest::getScheme()),
        );
    }

    public function getEntity()
    {
        return new GetCurrenciesResponse(static::getScheme());
    }

    /**
     * The response keys the currencies by code, so the result differs from the list that was sent.
     */
    public function testEntity()
    {
        $entity = $this->getEntity();
        $childScheme = GetCurrenciesResultTest::getScheme();

        $this->compareFields($entity, array('result' => array($childScheme['code'] => $childScheme)));
        $this->assertEntityValid($entity);
        $this->assertRequestEntityInvalid($entity);

        return $entity;
    }

    public function testResultIsKeyedByCode()
    {
        $response = new GetCurrenciesResponse();
        $response->setResult(json_decode('[{"code":"EUR"},{"code":"USD"}]'));

        $this->assertSame(array('EUR', 'USD'), array_keys($response->getResult()));
        $this->assertContainsOnlyInstancesOf(GetCurrenciesResult::class, $response->getResult());
    }

    public function testResultSurvivesRoundTrip()
    {
        $response = new GetCurrenciesResponse();
        $response->setResult(json_decode('[{"code":"EUR"},{"code":"USD"}]'));

        $fromResult = (new GetCurrenciesResponse())->setResult($response->getResult());
        $fromArray = new GetCurrenciesResponse($response->toArray());

        $this->assertSame(array('EUR', 'USD'), array_keys($fromResult->getResult()));
        $this->assertSame(array('EUR', 'USD'), array_keys($fromArray->getResult()));
    }

    public function testItemsThatAreNotCurrenciesAreSkipped()
    {
        $response = new GetCurrenciesResponse();
        $response->setResult(array(null, 5, '', array('code' => 'EUR')));

        $this->assertSame(array('EUR'), array_keys($response->getResult()));
    }

    public function testSingleObjectGivesEmptyList()
    {
        $response = new GetCurrenciesResponse();
        $response->setResult(array('code' => 'EUR', 'name' => 'Euro'));

        $this->assertSame(array(), $response->getResult());
    }
}
