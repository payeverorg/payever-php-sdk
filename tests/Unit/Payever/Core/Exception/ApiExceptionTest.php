<?php

namespace Payever\Tests\Unit\Payever\Core\Exception;

use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\CommunicationException;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Core\Exception\ApiException
 */
class ApiExceptionTest extends TestCase
{
    public function testFromResponseParsesError()
    {
        $body = '{"error":"invalid_grant","error_description":"Token expired"}';
        $exception = ApiException::fromResponse(400, $body);

        $this->assertSame('invalid_grant: Token expired', $exception->getMessage());
        $this->assertSame(400, $exception->getCode());
        $this->assertSame(400, $exception->getHttpCode());
        $this->assertSame('invalid_grant', $exception->getError());
        $this->assertSame('Token expired', $exception->getErrorDescription());
        $this->assertSame($body, $exception->getResponseBody());
    }

    public function testFromResponseUsesMessageField()
    {
        $exception = ApiException::fromResponse(404, '{"message":"Payment not found"}');

        $this->assertSame('Payment not found', $exception->getMessage());
        $this->assertNull($exception->getError());
        $this->assertSame('Payment not found', $exception->getErrorDescription());
    }

    public function testFromResponseEncodesArrayValues()
    {
        $exception = ApiException::fromResponse(422, '{"error":{"field":"amount"},"message":["a","b"]}');

        $this->assertSame('{"field":"amount"}: ["a","b"]', $exception->getMessage());
        $this->assertSame('{"field":"amount"}', $exception->getError());
        $this->assertSame('["a","b"]', $exception->getErrorDescription());
    }

    public function testFromResponseWithNonJsonBody()
    {
        $exception = ApiException::fromResponse(502, 'Bad Gateway');

        $this->assertSame('Bad Gateway', $exception->getMessage());
        $this->assertNull($exception->getError());
        $this->assertNull($exception->getErrorDescription());
    }

    public function testFromResponseWithEmptyBodyNamesTheStatus()
    {
        $exception = ApiException::fromResponse(302, '');

        $this->assertSame('payever returned HTTP 302', $exception->getMessage());
        $this->assertSame(302, $exception->getCode());
        $this->assertSame('', $exception->getResponseBody());
    }

    /**
     * @dataProvider statusProvider
     *
     * @param int  $status
     * @param bool $auth
     * @param bool $client
     * @param bool $server
     * @param bool $retryable
     */
    public function testClassification($status, $auth, $client, $server, $retryable)
    {
        $exception = ApiException::fromResponse($status, '');

        $this->assertSame($auth, $exception->isAuthenticationError());
        $this->assertSame($client, $exception->isClientError());
        $this->assertSame($server, $exception->isServerError());
        $this->assertSame($retryable, $exception->isRetryable());
    }

    /**
     * @return array
     */
    public static function statusProvider()
    {
        // Columns: status, auth, client, server, retryable.
        return array(
            '302' => array(302, false, false, false, false),
            '400' => array(400, false, true, false, false),
            '401' => array(401, true, true, false, false),
            '403' => array(403, true, true, false, false),
            '404' => array(404, false, true, false, false),
            '422' => array(422, false, true, false, false),
            '429' => array(429, false, true, false, true),
            '500' => array(500, false, false, true, false),
            '502' => array(502, false, false, true, true),
            '503' => array(503, false, false, true, true),
            '504' => array(504, false, false, true, true),
        );
    }

    public function testIsBackwardCompatible()
    {
        $exception = ApiException::fromResponse(400, '');

        $this->assertInstanceOf(CommunicationException::class, $exception);
        $this->assertInstanceOf(\UnexpectedValueException::class, $exception);
    }
}
