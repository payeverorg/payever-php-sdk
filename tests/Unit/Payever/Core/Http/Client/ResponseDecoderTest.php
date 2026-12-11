<?php

namespace Payever\Tests\Unit\Payever\Core\Http\Client;

use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\PayeverException;
use Payever\Sdk\Core\Http\Client\HttpResponse;
use Payever\Sdk\Core\Http\Client\ResponseDecoder;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\ResponseEntity\AuthenticationResponse;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use PHPUnit\Framework\TestCase;

/**
 * A successful response is loaded into the response entity, so its body must be JSON (or empty).
 * Only a 2xx status is a success. Redirects are not followed and count as errors.
 *
 * @see \Payever\Sdk\Core\Http\Client\ResponseDecoder::decode()
 */
class ResponseDecoderTest extends TestCase
{
    public static function invalidBodyProvider(): array
    {
        return [
            'HTML page of a proxy' => ['<html>502 Bad Gateway</html>'],
            'JSON true' => ['true'],
            'JSON number' => ['123'],
            'JSON null' => ['null'],
            'JSON string' => ['"ok"'],
            'whitespace only' => [" \n"],
        ];
    }

    /**
     * @dataProvider invalidBodyProvider
     */
    public function testBodyThatIsNotJsonThrowsApiException(string $body)
    {
        try {
            $this->decode(200, $body);
            $this->fail('ApiException expected');
        } catch (PayeverException $exception) {
            $this->assertInstanceOf(ApiException::class, $exception);
            $this->assertSame('payever returned a response that is not JSON', $exception->getMessage());
            $this->assertSame(200, $exception->getHttpCode());
            $this->assertSame(0, $exception->getCode());
            $this->assertSame($body, $exception->getResponseBody());
        }
    }

    public static function validBodyProvider(): array
    {
        return [
            'empty body' => ['', null],
            'JSON object' => ['{"access_token":"abc"}', 'abc'],
            'empty JSON object' => ['{}', null],
            'empty JSON array' => ['[]', null],
        ];
    }

    /**
     * @dataProvider validBodyProvider
     */
    public function testJsonOrEmptyBodyIsLoaded(string $body, ?string $expectedToken)
    {
        $response = $this->decode(200, $body);

        $this->assertFalse($response->isFailed());
        $this->assertSame($expectedToken, $response->getResponseEntity()->getAccessToken());
    }

    public static function errorBodyProvider(): array
    {
        return [
            'plain response' => [AuthenticationResponse::class],
            'wraps body into result' => [GetTransactionResponse::class],
            'wraps body into call' => [RetrieveApiCallResponse::class],
            'currencies' => [GetCurrenciesResponse::class],
            'company search' => [CompanySearchResponse::class],
            'subscription history' => [SubscriptionHistoryResponse::class],
        ];
    }

    /**
     * A 2xx error body throws before it is loaded, so wrapping responses don't hide it in "result" or "call".
     *
     * @dataProvider errorBodyProvider
     */
    public function testErrorBodyIn2xxThrowsApiException(string $entityClass)
    {
        $body = '{"error":"not_found","error_description":"Not found"}';

        try {
            $this->decode(200, $body, new $entityClass());
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame('not_found: Not found', $exception->getMessage());
            $this->assertSame('not_found', $exception->getError());
            $this->assertSame('Not found', $exception->getErrorDescription());
            $this->assertSame(200, $exception->getHttpCode());
            $this->assertSame($body, $exception->getResponseBody());
        }
    }

    public static function notErrorBodyProvider(): array
    {
        return [
            'empty error' => ['{"error":"","access_token":"abc"}'],
            'null error' => ['{"error":null,"access_token":"abc"}'],
            'list body' => ['[{"error":"x"}]'],
        ];
    }

    /**
     * @dataProvider notErrorBodyProvider
     */
    public function testEmptyErrorIsNotAnErrorBody(string $body)
    {
        $this->assertFalse($this->decode(200, $body)->isFailed());
    }

    public function testErrorStatusIsReportedBeforeBodyCheck()
    {
        try {
            $this->decode(502, '<html>502 Bad Gateway</html>');
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            // The HTTP error is reported as such, with the status as the code.
            $this->assertSame(502, $exception->getCode());
            $this->assertSame('<html>502 Bad Gateway</html>', $exception->getMessage());
        }
    }

    public static function notSuccessfulStatusProvider(): array
    {
        return [
            'redirect with empty body' => [302, ''],
            'redirect with HTML' => [302, '<html>Moved</html>'],
            'not modified' => [304, ''],
            'informational' => [101, ''],
            'last before 2xx' => [199, ''],
            'first after 2xx' => [300, ''],
            'no status' => [0, ''],
        ];
    }

    /**
     * @dataProvider notSuccessfulStatusProvider
     */
    public function testDecodeThrowsOutside2xx(int $statusCode, string $body)
    {
        $this->assertStatusError($statusCode, $body, function () use ($statusCode, $body) {
            $this->decode($statusCode, $body);
        });
    }

    /**
     * @dataProvider notSuccessfulStatusProvider
     */
    public function testBodyThrowsOutside2xx(int $statusCode, string $body)
    {
        $this->assertStatusError($statusCode, $body, function () use ($statusCode, $body) {
            (new ResponseDecoder())->body($this->httpResponse($statusCode, $body));
        });
    }

    /**
     * @dataProvider notSuccessfulStatusProvider
     */
    public function testDownloadFailsOutside2xx(int $statusCode, string $body)
    {
        try {
            (new ResponseDecoder())->assertDownloaded($this->httpResponse($statusCode, $body));
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame('Could not download the file', $exception->getMessage());
            $this->assertSame($statusCode, $exception->getCode());
            $this->assertSame($statusCode, $exception->getHttpCode());
        }
    }

    public static function successfulStatusProvider(): array
    {
        return [
            '200' => [200],
            '201' => [201],
            '204' => [204],
            '299' => [299],
        ];
    }

    /**
     * @dataProvider successfulStatusProvider
     */
    public function testEvery2xxIsSuccessful(int $statusCode)
    {
        $decoder = new ResponseDecoder();

        $this->assertFalse($this->decode($statusCode, '{}')->isFailed());
        $this->assertSame('report', $decoder->body($this->httpResponse($statusCode, 'report')));
        $decoder->assertDownloaded($this->httpResponse($statusCode, ''));
    }

    private function assertStatusError(int $statusCode, string $body, callable $call): void
    {
        try {
            $call();
            $this->fail('ApiException expected');
        } catch (ApiException $exception) {
            $this->assertSame($statusCode, $exception->getCode());
            $this->assertSame($statusCode, $exception->getHttpCode());
            $this->assertSame($body, $exception->getResponseBody());
            $this->assertSame($body !== '' ? $body : 'payever returned HTTP ' . $statusCode, $exception->getMessage());
        }
    }

    private function httpResponse(int $statusCode, string $body): HttpResponse
    {
        return (new HttpResponse())->setStatusCode($statusCode)->setBody($body);
    }

    private function decode(int $statusCode, string $body, $responseEntity = null)
    {
        $request = RequestBuilder::get('https://example.com/api')
            ->setResponseEntity($responseEntity ?? new AuthenticationResponse())
            ->build();

        return (new ResponseDecoder())->decode(
            $request,
            $this->httpResponse($statusCode, $body)
        );
    }
}
