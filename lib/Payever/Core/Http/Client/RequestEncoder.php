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
use Payever\Sdk\Core\Enum\MediaType;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Core\Helper\StringHelper;
use Payever\Sdk\Core\Http\Request;

/**
 * Converts an SDK request into the HTTP request passed to an HTTP sender.
 *
 * @internal Used by Connection.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class RequestEncoder
{
    private const METHODS_WITH_BODY = [
        Request::METHOD_POST,
        Request::METHOD_PUT,
        Request::METHOD_PATCH,
        Request::METHOD_DELETE,
    ];

    /**
     * @param RequestInterface $request
     *
     * @return HttpRequest
     *
     * @throws ValidationException If the request entity is not valid.
     */
    public function encode(RequestInterface $request): HttpRequest
    {
        if (!$request->validate()) {
            throw ValidationException::forEntity($request->getRequestEntity());
        }

        return (new HttpRequest())
            ->setMethod($request->getMethod())
            ->setUrl($this->buildUrl($request))
            ->setHeaders($this->buildHeaders($request))
            ->setBody($this->encodeBody($request))
            ->setProtocolVersion($request->getProtocolVersion());
    }

    /**
     * Builds the request URL. GET parameters are appended to the query string.
     *
     * @param RequestInterface $request
     *
     * @return string
     */
    private function buildUrl(RequestInterface $request): string
    {
        $url = (string) $request->getUrl();

        if ($request->getMethod() !== Request::METHOD_GET) {
            return $url;
        }

        $params = $request->toArray();
        if (!$params) {
            return $url;
        }

        $paramChar = strpos($url, '?') === false ? '?' : '&';

        return $url . $paramChar . http_build_query($params);
    }

    /**
     * @param RequestInterface $request
     *
     * @return string[] Header values by name.
     */
    private function buildHeaders(RequestInterface $request): array
    {
        return array_map('strval', $request->getHeaders());
    }

    /**
     * Encodes the body according to the Content-Type header.
     * Other content types keep the array, which is sent as multipart/form-data.
     *
     * @param RequestInterface $request
     *
     * @return string|array|null
     */
    private function encodeBody(RequestInterface $request)
    {
        if (!in_array($request->getMethod(), self::METHODS_WITH_BODY, true)) {
            return null;
        }

        $body = $request->toArray();

        switch ($request->getMediaType()) {
            case MediaType::FORM_URLENCODED:
                return http_build_query($body);
            case MediaType::JSON:
                return StringHelper::jsonEncode($body);
            case MediaType::NDJSON:
                return $this->encodeNdJson($body);
        }

        return $body;
    }

    /**
     * Encodes the data as NDJSON, one JSON line per top-level key.
     *
     * @param array $data
     *
     * @return string
     */
    private function encodeNdJson(array $data): string
    {
        $result = [];
        foreach ($data as $key => $item) {
            $result[] = StringHelper::jsonEncode([$key => $item]);
        }

        return implode(PHP_EOL, $result);
    }
}
