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

use Payever\Sdk\Core\Base\HttpSenderInterface;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\Request;
use RuntimeException;

/**
 * Default HTTP sender. Sends requests with the cURL extension.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class CurlClient implements HttpSenderInterface
{
    /**
     * Fixed timeout for downloads, as files can take longer than API calls.
     */
    private const DOWNLOAD_TIMEOUT = 100;
    private const DOWNLOAD_CONNECT_TIMEOUT = 15;

    /**
     * cURL values for CURLOPT_HTTP_VERSION, as numbers: CURL_HTTP_VERSION_2_0 is missing before libcurl 7.33.
     */
    private const CURL_HTTP_VERSIONS = [
        Request::HTTP_VERSION_1_0 => 1, // CURL_HTTP_VERSION_1_0
        Request::HTTP_VERSION_1_1 => 2, // CURL_HTTP_VERSION_1_1
        Request::HTTP_VERSION_2_0 => 3, // CURL_HTTP_VERSION_2_0
    ];

    private const DEFAULT_OPTIONS = [
        CURLOPT_HEADER         => 0,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 15,
    ];

    /** @var array */
    private $curlOptions;

    /**
     * @param array $curlOptions CURLOPT_* options over the defaults. The request sets URL, method, headers and body.
     */
    public function __construct(array $curlOptions = [])
    {
        if (!extension_loaded('curl')) {
            throw new RuntimeException('cURL PHP extension must be enabled in order to use CurlClient');
        }

        $this->curlOptions = array_replace(self::DEFAULT_OPTIONS, $curlOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function send(HttpRequest $request): HttpResponse
    {
        $options = $this->getOptions($request);

        $method = $request->getMethod();
        if ($method === Request::METHOD_POST) {
            $options[CURLOPT_POST] = true;
        } elseif ($method !== Request::METHOD_GET) {
            $options[CURLOPT_CUSTOMREQUEST] = $method;
        }

        if ($request->getBody() !== null) {
            $options[CURLOPT_POSTFIELDS] = $request->getBody();
        }

        return $this->exec($options);
    }

    /**
     * {@inheritdoc}
     */
    public function download(HttpRequest $request, $stream): HttpResponse
    {
        $options = $this->getOptions($request, [
            CURLOPT_TIMEOUT        => self::DOWNLOAD_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => self::DOWNLOAD_CONNECT_TIMEOUT,
        ]);

        // The body is written to the file. CURLOPT_RETURNTRANSFER would override CURLOPT_FILE if applied after it.
        unset($options[CURLOPT_RETURNTRANSFER]);
        $options[CURLOPT_FILE] = $stream;

        return $this->exec($options);
    }

    /**
     * Merges the cURL options. Later sources win: defaults, constructor options, $override, the request.
     *
     * @param HttpRequest $request
     * @param array       $override CURLOPT_* options for this call.
     *
     * @return array
     */
    private function getOptions(HttpRequest $request, array $override = []): array
    {
        $headers = [];
        foreach ($request->getHeaders() as $name => $value) {
            $headers[] = sprintf('%s: %s', $name, $value);
        }

        return array_replace($this->curlOptions, $override, [
            CURLOPT_URL            => $request->getUrl(),
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_HTTP_VERSION   => self::CURL_HTTP_VERSIONS[$request->getProtocolVersion()] ?? CURL_HTTP_VERSION_1_1,
        ]);
    }

    /**
     * @param array $options
     *
     * @return HttpResponse
     *
     * @throws ConfigurationException If cURL rejects an option, e.g. HTTP/2 with a libcurl that lacks it.
     * @throws TransportException
     */
    private function exec(array $options): HttpResponse
    {
        $handle = curl_init();
        if ($handle === false) {
            throw TransportException::fromCurlError(0, 'Could not get cURL resource');
        }

        if (!curl_setopt_array($handle, $options)) {
            $errorNumber = curl_errno($handle);

            throw new ConfigurationException(
                sprintf('Could not set cURL options: %s', curl_strerror($errorNumber)),
                $errorNumber
            );
        }

        $result       = curl_exec($handle);
        $httpCode     = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $errorMessage = curl_error($handle);
        $errorNumber  = curl_errno($handle);

        if (PHP_VERSION_ID < 80000) {
            curl_close($handle);
        }

        if ($errorNumber !== 0) {
            throw TransportException::fromCurlError($errorNumber, $errorMessage, $httpCode);
        }

        // With CURLOPT_FILE the body is written to the file and curl_exec() returns true.
        return (new HttpResponse())
            ->setStatusCode($httpCode)
            ->setBody(is_string($result) ? $result : '');
    }
}
