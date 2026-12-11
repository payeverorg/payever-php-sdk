<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Client
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\Client;

use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Http\Response;

/**
 * Converts the HTTP response of an HTTP sender into an SDK response, or throws ApiException.
 *
 * @internal Used by Connection.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class ResponseDecoder
{
    /**
     * @param RequestInterface $request Request that provides the request and response entities.
     * @param HttpResponse     $httpResponse
     *
     * @return ResponseInterface
     *
     * @throws ApiException If the status is outside 2xx, the body is not JSON or it is an error body.
     */
    public function decode(RequestInterface $request, HttpResponse $httpResponse): ResponseInterface
    {
        $this->assertSuccessful($httpResponse);
        $this->assertJsonBody($httpResponse);
        $this->assertNoErrorBody($httpResponse);

        $response = new Response();
        $response
            ->setRequestEntity($request->getRequestEntity())
            ->setResponseEntity($request->getResponseEntity())
            ->load($httpResponse->getBody());

        return $response;
    }

    /**
     * @param HttpResponse $httpResponse
     *
     * @return string The raw body.
     *
     * @throws ApiException If the status is outside 2xx.
     */
    public function body(HttpResponse $httpResponse): string
    {
        $this->assertSuccessful($httpResponse);

        return $httpResponse->getBody();
    }

    /**
     * @param HttpResponse $httpResponse Response of a download.
     *
     * @return void
     *
     * @throws ApiException If the status is outside 2xx. The body was written to the file,
     *                      so the message is generic.
     */
    public function assertDownloaded(HttpResponse $httpResponse): void
    {
        $httpCode = $httpResponse->getStatusCode();

        if ($httpCode < 200 || $httpCode >= 300) {
            throw (new ApiException('Could not download the file', $httpCode))->setHttpCode($httpCode);
        }
    }

    /**
     * Only 2xx is a success. Redirects are not followed, so their body is not the API response.
     *
     * @param HttpResponse $httpResponse
     *
     * @return void
     *
     * @throws ApiException If the status is outside 2xx.
     */
    private function assertSuccessful(HttpResponse $httpResponse): void
    {
        $httpCode = $httpResponse->getStatusCode();

        if ($httpCode < 200 || $httpCode >= 300) {
            throw ApiException::fromResponse($httpCode, $httpResponse->getBody());
        }
    }

    /**
     * The body is loaded into a response entity, so it must be a JSON object or array.
     * An empty body (e.g. 204 No Content) gives an empty entity.
     *
     * @param HttpResponse $httpResponse
     *
     * @return void
     *
     * @throws ApiException
     */
    private function assertJsonBody(HttpResponse $httpResponse): void
    {
        $body = $httpResponse->getBody();

        if ($body !== '' && !is_array(json_decode($body, true))) {
            throw ApiException::fromInvalidBody($httpResponse->getStatusCode(), $body);
        }
    }

    /**
     * A 2xx body can still be an error, e.g. {"error": "not_found"}.
     * Checked before loading, as some response entities wrap the whole body into "result" or "call".
     *
     * @param HttpResponse $httpResponse
     *
     * @return void
     *
     * @throws ApiException If the body has an error.
     */
    private function assertNoErrorBody(HttpResponse $httpResponse): void
    {
        $data = json_decode($httpResponse->getBody(), true);
        $hasError = is_array($data) && !empty($data['error']);

        if ($hasError) {
            throw ApiException::fromResponse($httpResponse->getStatusCode(), $httpResponse->getBody());
        }
    }
}
