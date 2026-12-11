<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use PHPUnit\Framework\TestCase;

/**
 * Response entities loaded from the API body as Response::load() decodes it (stdClass).
 */
class DecodedResponseDataTest extends TestCase
{
    public function testErrorObjectIsEncodedAsString()
    {
        $entity = new ResponseEntity(json_decode('{"error":{"code":"x","message":"Bad"}}'));

        $this->assertTrue($entity->isFailed());
        $this->assertSame('{"code":"x","message":"Bad"}', $entity->getError());

        $exception = new CommunicationException($entity->getErrorDescription() ?: $entity->getError());
        $this->assertSame('{"code":"x","message":"Bad"}', $exception->getMessage());
    }

    public function testErrorDescriptionObjectIsEncodedAsString()
    {
        $entity = new ResponseEntity(json_decode('{"error":"invalid","error_description":{"field":"amount"}}'));

        $this->assertSame('invalid', $entity->getError());
        $this->assertSame('{"field":"amount"}', $entity->getErrorDescription());
    }

    /**
     * @return array
     */
    public static function wrappedResponseProvider()
    {
        return array(
            'GetTransactionResponse' => array(
                GetTransactionResponse::class,
                '{"id":"abc","status":"STATUS_NEW"}',
                '{"result":{"id":"abc","status":"STATUS_NEW"}}',
                'result',
                array('id' => 'abc', 'status' => 'STATUS_NEW'),
            ),
            'RetrieveApiCallResponse' => array(
                RetrieveApiCallResponse::class,
                '{"id":"call-1","status":"new"}',
                '{"call":{"id":"call-1","status":"new"}}',
                'call',
                array('id' => 'call-1', 'status' => 'new'),
            ),
            'GetCurrenciesResponse' => array(
                GetCurrenciesResponse::class,
                '[{"code":"EUR","name":"Euro"},{"code":"USD","name":"US Dollar"}]',
                '{"result":[{"code":"EUR","name":"Euro"},{"code":"USD","name":"US Dollar"}]}',
                'result',
                array(
                    'EUR' => array('code' => 'EUR', 'name' => 'Euro'),
                    'USD' => array('code' => 'USD', 'name' => 'US Dollar'),
                ),
            ),
            'CompanySearchResponse' => array(
                CompanySearchResponse::class,
                '[{"id":"c-1"},{"id":"c-2"}]',
                '{"result":[{"id":"c-1"},{"id":"c-2"}]}',
                'result',
                array(array('id' => 'c-1'), array('id' => 'c-2')),
            ),
        );
    }

    /**
     * Bare and wrapped bodies must give the same entity.
     *
     * @dataProvider wrappedResponseProvider
     *
     * @param string $class
     * @param string $bareBody
     * @param string $wrappedBody
     * @param string $key
     * @param array  $expected
     */
    public function testBareAndWrappedBodiesGiveSameData($class, $bareBody, $wrappedBody, $key, $expected)
    {
        /** @var ResponseEntity $bare */
        $bare = new $class();
        $bare->load(json_decode($bareBody));

        /** @var ResponseEntity $wrapped */
        $wrapped = new $class();
        $wrapped->load(json_decode($wrappedBody));

        $this->assertEquals($expected, $this->getLoadedData($bare, $key));
        $this->assertEquals($expected, $this->getLoadedData($wrapped, $key));
    }

    /**
     * Returns the loaded call or result as arrays, keeping the result keys.
     *
     * @param ResponseEntity $entity
     * @param string         $key
     *
     * @return array
     */
    private function getLoadedData(ResponseEntity $entity, $key)
    {
        $value = $key === 'call' ? $entity->getCall() : $entity->getResult();

        if (!is_array($value)) {
            return $value->toArray();
        }

        return array_map(
            function ($item) {
                return $item->toArray();
            },
            $value
        );
    }
}
