<?php

namespace Payever\Tests\Unit\Payever\Core\Http\MessageEntity;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Http\MessageEntity\CallEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PurchaseEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrievePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\AddressEntity;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;

/**
 * Class ResponseEntityTest
 *
 * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity
 */
class ResponseEntityTest extends TestCase
{
    /**
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::setCall()
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::setResult()
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::isValid()
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::isSuccessful()
     *
     * @throws \Exception
     */
    public function testValidation()
    {
        $call = [
            'created_at' => time(),
            'status' => 'success',
            'id' => bin2hex(random_bytes(16)),
        ];
        $result = [];

        $responseEntity = new ResponseEntity();

        $responseEntity->setCall($call);
        $responseEntity->setResult($result);

        $this->assertInstanceOf(CallEntity::class, $responseEntity->getCall());
        $this->assertInstanceOf(ResultEntity::class, $responseEntity->getResult());
        $this->assertSame([], $responseEntity->getResult()->toArray());
        $this->assertTrue($responseEntity->isSuccessful());
        $this->assertFalse($responseEntity->isFailed());
        $this->assertTrue($responseEntity->isValid());
    }

    /**
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::setError()
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::setErrorDescription()
     * @see \Payever\Sdk\Core\Http\MessageEntity\ResponseEntity::isFailed()
     */
    public function testError()
    {
        $error = 'ERROR';
        $errorDescr = 'ERROR_HAPPENED';

        $responseEntity = new ResponseEntity();
        $responseEntity->setError($error);
        $responseEntity->setErrorDescription($errorDescr);

        $this->assertTrue($responseEntity->isFailed());
        $this->assertFalse($responseEntity->isSuccessful());
        $this->assertEquals($error, $responseEntity->getError());
        $this->assertEquals($errorDescr, $responseEntity->getErrorDescription());

        $errors = ['error1', 'error2'];
        $responseEntity->setError($errors);
        $responseEntity->setErrorDescription($errors);
        $this->assertEquals(json_encode($errors), $responseEntity->getError());
        $this->assertEquals(json_encode($errors), $responseEntity->getErrorDescription());
    }

    /**
     * Decoded JSON, also from toString(), loads like the same data as an array.
     *
     * @dataProvider wrappedResponseProvider
     */
    public function testLoadFromDecodedJsonMatchesArray(string $class, array $data)
    {
        $fromArray = new $class($data);

        $this->assertSame($fromArray->toArray(), (new $class(json_decode(json_encode($data))))->toArray());
        $this->assertSame($fromArray->toArray(), (new $class(json_decode($fromArray->toString(), true)))->toArray());
    }

    /**
     * Responses whose load() wraps data without the "result" or "call" key.
     *
     * @return array
     */
    public static function wrappedResponseProvider(): array
    {
        return [
            'currencies' => [GetCurrenciesResponse::class, ['result' => [['code' => 'EUR'], ['code' => 'USD']]]],
            'transaction' => [GetTransactionResponse::class, ['result' => ['id' => 'p1']]],
            'api call' => [RetrieveApiCallResponse::class, ['call' => ['id' => 'c1']]],
            'subscription history' => [SubscriptionHistoryResponse::class, ['result' => [['id' => 'h1']]]],
            'company search' => [CompanySearchResponse::class, ['result' => [['id' => 'co1'], ['id' => 'co2']]]],
        ];
    }

    public function testMissingResultIsEmptyEntity()
    {
        $response = new RetrievePaymentResponse(['call' => ['status' => 'success']]);

        $this->assertInstanceOf(PaymentResult::class, $response->getResult());
        $this->assertSame([], $response->getResult()->toArray());
        $this->assertNull($response->getResult()->getStatus());
    }

    public function testNestedEntityOfResultIsEmptyEntity()
    {
        $response = new RetrievePaymentResponse(['result' => ['id' => 'p1', 'address' => null]]);

        $this->assertInstanceOf(AddressEntity::class, $response->getResult()->getAddress());
        $this->assertNull($response->getResult()->getAddress()->getCity());
    }

    public function testEmptyEntityIsNotStored()
    {
        $response = new RetrievePaymentResponse(['result' => ['id' => 'p1']]);
        $response->getResult()->getAddress()->setCity('Berlin');

        $this->assertNull($response->getResult()->getAddress()->getCity());
        $this->assertSame(['result' => ['id' => 'p1']], $response->toArray());
    }

    public function testScalarFieldStaysNull()
    {
        $this->assertNull((new RetrievePaymentResponse(['result' => ['id' => 'p1']]))->getResult()->getStatus());
    }

    public function testRequestEntityFieldStaysNull()
    {
        $request = new CreatePaymentRequest();

        $this->assertNull($request->getPurchase());
        $this->assertNotInstanceOf(PurchaseEntity::class, $request->getPurchase());
    }

    public function testListResultStaysNullOrList()
    {
        $this->assertNull((new CompanySearchResponse())->getResult());
        $this->assertNull((new GetCurrenciesResponse())->getResult());
        $this->assertSame([], (new GetCurrenciesResponse(['result' => []]))->getResult());
    }
}
