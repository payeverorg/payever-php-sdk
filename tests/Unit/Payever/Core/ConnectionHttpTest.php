<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\RequestEntity\AuthenticationRequest;
use Payever\Sdk\Core\Http\ResponseEntity\DynamicResponse;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingLogger;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;

/**
 * Tests encoding, decoding and debug logging of Connection with a fake transport.
 *
 * @see \Payever\Sdk\Core\Connection
 * @see \Payever\Sdk\Core\Http\Client\RequestEncoder
 * @see \Payever\Sdk\Core\Http\Client\ResponseDecoder
 *
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
class ConnectionHttpTest extends TestCase
{
    /** @var QueueTransport */
    private $sender;

    /** @var RecordingLogger */
    private $logger;

    /** @var Connection */
    private $connection;

    protected function setUp(): void
    {
        $this->sender = new QueueTransport();
        $this->logger = new RecordingLogger();
        // Public endpoints need no credentials.
        $this->connection = new Connection(new ClientConfiguration(), null, $this->logger, $this->sender);
    }

    public function testSendEncodesJsonBodyAndDecodesResponse()
    {
        $this->sender->respond(200, '{"amount":100}');
        $request = RequestBuilder::post('https://example.com/api')
            ->setContentTypeJson()
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->setResponseEntity(new DynamicResponse())
            ->build();

        $response = $this->connection->send($request);

        $sent = $this->sender->sent[0];
        $this->assertSame('POST', $sent->getMethod());
        $this->assertSame('https://example.com/api', $sent->getUrl());
        $this->assertSame('application/json', $sent->getHeaders()['Content-Type']);
        $this->assertArrayHasKey('User-agent', $sent->getHeaders());
        $this->assertSame('{"amount":100}', $sent->getBody());
        $this->assertSame('1.1', $sent->getProtocolVersion());
        $this->assertSame(100, $response->getResponseEntity()->getAmount());
        $this->assertSame('{"amount":100}', $response->getData());
    }

    public function testProtocolVersionIsPassedOn()
    {
        $this->sender->respond();
        $request = RequestBuilder::get('https://example.com/api')->build();
        $request->setProtocolVersion(Request::HTTP_VERSION_2_0);

        $this->connection->fetch($request);

        $this->assertSame('2.0', $this->sender->sent[0]->getProtocolVersion());
    }

    public function testHeadersArePassedOnAsTheyAre()
    {
        $this->sender->respond();
        $request = RequestBuilder::get('https://example.com/api')
            ->addHeader('X-Callback', 'https://shop.example.com:8443/notify')
            ->addHeader('X-Empty', null)
            ->build();

        $this->connection->fetch($request);

        $headers = $this->sender->sent[0]->getHeaders();
        $this->assertSame('https://shop.example.com:8443/notify', $headers['X-Callback']);
        $this->assertSame('', $headers['X-Empty']);
    }

    public function testFormBodyIsUrlEncoded()
    {
        $this->sender->respond();
        $request = RequestBuilder::put('https://example.com/api')
            ->setContentTypeFormUrlencoded()
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->build();

        $this->connection->fetch($request);

        $this->assertSame('PUT', $this->sender->sent[0]->getMethod());
        $this->assertSame('amount=100', $this->sender->sent[0]->getBody());
    }

    public function testNdJsonBody()
    {
        $this->sender->respond();
        $request = RequestBuilder::post('https://example.com/api')
            ->addHeader('Content-Type', 'application/x-ndjson')
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->build();

        $this->connection->fetch($request);

        $this->assertSame('{"amount":100}', $this->sender->sent[0]->getBody());
    }

    public function testOtherContentTypeKeepsArrayBody()
    {
        $this->sender->respond();
        $request = RequestBuilder::post('https://example.com/api')
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->build();

        $this->connection->fetch($request);

        $this->assertSame(['amount' => 100], $this->sender->sent[0]->getBody());
    }

    public function testGetAppendsQueryAndSendsNoBody()
    {
        $this->sender->respond(200, 'raw content');
        $request = RequestBuilder::get('https://example.com/api?page=1')
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->build();

        $this->assertSame('raw content', $this->connection->fetch($request));
        $this->assertSame('https://example.com/api?page=1&amount=100', $this->sender->sent[0]->getUrl());
        $this->assertNull($this->sender->sent[0]->getBody());
    }

    public function testGetStartsQueryWhenUrlHasNone()
    {
        $this->sender->respond();
        $request = RequestBuilder::get('https://example.com/api')
            ->setRequestEntity($this->createRequestEntity(['amount' => 100]))
            ->build();

        $this->connection->fetch($request);

        $this->assertSame('https://example.com/api?amount=100', $this->sender->sent[0]->getUrl());
    }

    /**
     * Malformed UTF-8 must fail before sending instead of posting an empty JSON body.
     */
    public function testMalformedUtf8JsonBodyFailsBeforeSending()
    {
        $request = RequestBuilder::post('https://example.com/api')
            ->setContentTypeJson()
            ->setRequestEntity($this->createRequestEntity(['amount' => "sku-\xE4"]))
            ->build();

        try {
            $this->connection->send($request);
            $this->fail('Exception expected');
        } catch (\UnexpectedValueException $exception) {
            $this->assertStringContainsString('JSON Encode Error', $exception->getMessage());
        }

        $this->assertSame([], $this->sender->sent);
    }

    public function testMalformedUtf8NdJsonFails()
    {
        $request = RequestBuilder::post('https://example.com/api')
            ->addHeader('Content-Type', 'application/x-ndjson')
            ->setRequestEntity($this->createRequestEntity(['amount' => "sku-\xE4"]))
            ->build();

        $this->expectException(\UnexpectedValueException::class);

        $this->connection->fetch($request);
    }

    /**
     * @return array
     */
    public static function errorResponseProvider(): array
    {
        return [
            'error and description' => [
                '{"error":"invalid_grant","error_description":"Token expired"}',
                'invalid_grant: Token expired',
            ],
            'error only' => ['{"error":"invalid_grant"}', 'invalid_grant: {"error":"invalid_grant"}'],
            'message' => ['{"message":"Payment not found"}', 'Payment not found'],
            'message array' => ['{"message":["a","b"]}', '["a","b"]'],
            'raw body' => ['Bad Gateway', 'Bad Gateway'],
            'empty body' => ['', 'payever returned HTTP 404'],
        ];
    }

    /**
     * @dataProvider errorResponseProvider
     */
    public function testHttpErrorThrowsWithPayeverMessage(string $body, string $message)
    {
        $this->sender->respond(404, $body);

        try {
            $this->connection->send(RequestBuilder::get('https://example.com/api')->build());
            $this->fail('Exception expected');
        } catch (ApiException $exception) {
            $this->assertSame($message, $exception->getMessage());
            $this->assertSame(404, $exception->getCode());
            $this->assertSame(404, $exception->getHttpCode());
            $this->assertSame($body, $exception->getResponseBody());
        }
    }

    public function testFailedResponseEntityThrowsWithHttpCode()
    {
        $this->sender->respond(200, '{"error":"failed","error_description":"Declined"}');
        $request = RequestBuilder::get('https://example.com/api')
            ->setResponseEntity(new DynamicResponse())
            ->build();

        try {
            $this->connection->send($request);
            $this->fail('Exception expected');
        } catch (ApiException $exception) {
            $this->assertSame('failed: Declined', $exception->getMessage());
            $this->assertSame(200, $exception->getHttpCode());
            $this->assertSame('failed', $exception->getError());
            $this->assertSame('Declined', $exception->getErrorDescription());
        }
    }

    public function testTransportErrorIsThrownUnchanged()
    {
        $error = TransportException::fromCurlError(CURLE_OPERATION_TIMEDOUT, 'Operation timed out', 200);
        $this->sender->throwException($error);

        try {
            $this->connection->fetch(RequestBuilder::get('https://example.com/api')->build());
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame($error, $exception);
        }
    }

    public function testInvalidRequestThrowsBeforeSending()
    {
        $request = new class extends Request {
            public function validate(): bool
            {
                return false;
            }
        };
        $request->setMethod(Request::METHOD_GET)
            ->setUrl('https://example.com/api')
            ->setRequestEntity($this->createRequestEntity([]));

        try {
            $this->connection->fetch($request);
            $this->fail('Exception expected');
        } catch (ValidationException $exception) {
            $this->assertSame('Request entity is not valid', $exception->getMessage());
            $this->assertSame([], $exception->getMissingFields());
        }

        $this->assertSame([], $this->sender->sent);
    }

    public function testMissingRequiredFieldsAreNamedInTheException()
    {
        $entity = new class extends RequestEntity {
            /** @var mixed */
            protected $amount;

            /** @var mixed */
            protected $currency;

            public function getRequiredFields(): array
            {
                return ['amount', 'currency'];
            }
        };
        $request = RequestBuilder::post('https://example.com/api')->setRequestEntity($entity)->build();

        try {
            $this->connection->send($request);
            $this->fail('Exception expected');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Request entity is not valid, missing required fields: amount, currency',
                $exception->getMessage()
            );
            $this->assertSame(['amount', 'currency'], $exception->getMissingFields());
        }

        $this->assertSame([], $this->sender->sent);
    }

    /**
     * Logs the request and the response at debug level, then the failure once.
     */
    public function testFailedRequestLogsDebugLinesAndOneFailure()
    {
        $this->sender->respond(500, 'error');

        try {
            $this->connection->fetch(RequestBuilder::get('https://example.com/api')->build());
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame(500, $exception->getHttpCode());
        }

        $this->assertSame(
            [
                [LogLevel::DEBUG, 'HTTP Request GET https://example.com/api'],
                [LogLevel::DEBUG, 'HTTP Response GET https://example.com/api'],
                [LogLevel::CRITICAL, 'HTTP Request failed: 500 error'],
            ],
            array_map(static function (array $record): array {
                return [$record[0], $record[1]];
            }, $this->logger->records)
        );
    }

    public function testSecretsAreNotLogged()
    {
        $this->sender->respond(
            200,
            '{"access_token":"response-access","refresh_token":"response-refresh","scope":"API_CREATE_PAYMENT"}'
        );
        $request = RequestBuilder::post('https://example.com/oauth/v2/token')
            ->setContentTypeFormUrlencoded()
            ->addHeader('Authorization', 'Bearer header-access')
            ->setRequestEntity(
                (new AuthenticationRequest())
                    ->setClientId('the-client-id')
                    ->setClientSecret('request-secret')
                    ->setScope('API_CREATE_PAYMENT')
                    ->setGrantType('refresh_token')
                    ->setRefreshToken('request-refresh')
            )
            ->setResponseEntity(new DynamicResponse())
            ->build();

        $this->connection->send($request);

        // The real request still carries the secrets.
        $this->assertStringContainsString('request-secret', $this->sender->sent[0]->getBody());

        $log = json_encode($this->logger->records);
        $secrets = ['response-access', 'response-refresh', 'header-access', 'request-secret', 'request-refresh'];
        foreach ($secrets as $secret) {
            $this->assertStringNotContainsString($secret, $log);
        }
        $this->assertStringContainsString('the-client-id', $log);
        $this->assertStringContainsString('https:\/\/example.com\/oauth\/v2\/token', $log);
        $this->assertStringContainsString('API_CREATE_PAYMENT', $log);
    }

    public function testDownloadTokenIsNotLogged()
    {
        $this->sender->respond(404, '');
        $savePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_http_' . uniqid('', true) . '.pdf';

        try {
            $this->connection->download('https://example.com/file?token=download-token&page=1', $savePath);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame('Could not download the file', $exception->getMessage());
            $this->assertSame(404, $exception->getHttpCode());
        }

        $this->assertFalse(file_exists($savePath));
        $log = json_encode($this->logger->records);
        $this->assertStringNotContainsString('download-token', $log);
        $this->assertStringContainsString('token=*******&page=1', $log);
    }

    public function testDownloadWritesTheFile()
    {
        $directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_http_' . uniqid('', true);
        mkdir($directory);
        $savePath = $directory . DIRECTORY_SEPARATOR . 'file.pdf';
        $this->sender->respond(200, '%PDF');

        try {
            $this->connection->download('https://example.com/file', $savePath);

            $this->assertSame('%PDF', file_get_contents($savePath));
            $this->assertSame(['file.pdf'], array_values(array_diff(scandir($directory), ['.', '..'])));
            $this->assertSame('https://example.com/file', $this->sender->downloaded[0]->getUrl());
            $this->assertSame([], $this->sender->downloaded[0]->getHeaders());
        } finally {
            array_map('unlink', glob($directory . DIRECTORY_SEPARATOR . '*'));
            rmdir($directory);
        }
    }

    /**
     * @param array $data
     *
     * @return RequestEntity
     */
    private function createRequestEntity(array $data): RequestEntity
    {
        return new class ($data) extends RequestEntity {
            /** @var mixed */
            protected $amount;
        };
    }
}
