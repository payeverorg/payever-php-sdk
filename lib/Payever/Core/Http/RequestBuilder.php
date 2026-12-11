<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Http
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http;

use Payever\Sdk\Engine;
use Payever\Sdk\Core\Enum\MediaType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * This class represents Request Builder
 * RequestBuilder helps create HTTP requests by configuring the URL, method, headers, and parameters
 */
class RequestBuilder
{
    public const IDEMPOTENCY_HEADER = 'idempotency-key';
    public const FORCE_RETRY_HEADER = 'x-payever-force-retry';

    /** @var Request $request */
    protected $request;

    /**
     * @param string|null $url
     * @param string      $method One of Request::getMethods().
     *
     * @throws \InvalidArgumentException If the HTTP method is not supported.
     */
    public function __construct(?string $url = null, string $method = Request::METHOD_GET)
    {
        $this->request = new Request();

        $this->setUrl($url);
        $this->setMethod($method);
        $this->addDefaultHeaders();
    }

    /**
     * Instantiates RequestBuilder with GET method set
     *
     * @param string|null $url
     *
     * @return self
     */
    public static function get(?string $url = null): self
    {
        return new static($url, Request::METHOD_GET);
    }

    /**
     * Instantiates RequestBuilder with POST method set
     *
     * @param string|null $url
     *
     * @return self
     */
    public static function post(?string $url = null): self
    {
        return new static($url, Request::METHOD_POST);
    }

    /**
     * Instantiates RequestBuilder with PUT method set
     *
     * @param string|null $url
     *
     * @return self
     */
    public static function put(?string $url = null): self
    {
        return new static($url, Request::METHOD_PUT);
    }

    /**
     * Instantiates RequestBuilder with PATCH method set
     *
     * @param string|null $url
     *
     * @return self
     */
    public static function patch(?string $url = null): self
    {
        return new static($url, Request::METHOD_PATCH);
    }

    /**
     * Instantiates RequestBuilder with DELETE method set
     *
     * @param string|null $url
     *
     * @return self
     */
    public static function delete(?string $url = null): self
    {
        return new static($url, Request::METHOD_DELETE);
    }

    /**
     * Builds Request object
     *
     * @return Request
     */
    public function build(): Request
    {
        return clone $this->request;
    }

    /**
     * Returns URL
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->request->getUrl();
    }

    /**
     * Sets URL
     *
     * @param string|null $url
     *
     * @return $this
     */
    public function setUrl(?string $url): self
    {
        $this->request->setUrl($url);

        return $this;
    }

    /**
     * Returns Http method used
     *
     * @return string
     */
    public function getMethod(): string
    {
        return $this->request->getMethod();
    }

    /**
     * Sets Http Method
     *
     * @param string $method One of Request::getMethods(), case-insensitive.
     *
     * @return $this
     *
     * @throws \InvalidArgumentException If the HTTP method is not supported.
     */
    public function setMethod(string $method = Request::METHOD_GET): self
    {
        $this->request->setMethod($method);

        return $this;
    }

    /**
     * Get Protocol version
     *
     * @return string One of Request::PROTOCOL_VERSIONS, e.g. '1.1'.
     */
    public function getProtocolVersion(): string
    {
        return $this->request->getProtocolVersion();
    }

    /**
     * Set Protocol Version
     *
     * @param string $protocolVersion One of Request::PROTOCOL_VERSIONS, e.g. '1.1'.
     *
     * @return $this
     *
     * @throws \InvalidArgumentException If the protocol version is not supported.
     */
    public function setProtocolVersion(string $protocolVersion): self
    {
        $this->request->setProtocolVersion($protocolVersion);

        return $this;
    }

    /**
     * Returns Headers array
     *
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->request->getHeaders();
    }

    /**
     * Adds a header, replacing any header of the same name in any letter case
     *
     * @param string      $name
     * @param string|null $value
     *
     * @return $this
     */
    public function addHeader(string $name, ?string $value = null): self
    {
        $this->request->addHeader($name, $value);

        return $this;
    }

    /**
     * Removes the header with the given name, in any letter case
     *
     * @param string $name
     *
     * @return $this
     */
    public function removeHeader(string $name): self
    {
        $this->request->removeHeader($name);

        return $this;
    }

    /**
     * Returns Request Entity used
     *
     * @return RequestEntity
     */
    public function getRequestEntity(): RequestEntity
    {
        return $this->request->getRequestEntity();
    }

    /**
     * Sets Request Entity
     *
     * @param RequestEntity $requestEntity
     *
     * @return $this
     */
    public function setRequestEntity(RequestEntity $requestEntity): self
    {
        $this->request->setRequestEntity($requestEntity);

        return $this;
    }

    /**
     * Returns Response Entity used
     *
     * @return ResponseEntity
     */
    public function getResponseEntity(): ResponseEntity
    {
        return $this->request->getResponseEntity();
    }

    /**
     * Sets ResponseInterface Entity
     *
     * @param ResponseEntity $responseEntity
     *
     * @return $this
     */
    public function setResponseEntity(ResponseEntity $responseEntity): self
    {
        $this->request->setResponseEntity($responseEntity);

        return $this;
    }

    /**
     * Send payload as JSON string
     */
    public function setContentTypeJson(): self
    {
        $this->addHeader('Content-Type', MediaType::JSON);

        return $this;
    }

    /**
     * Send payload as application/x-www-form-urlencoded
     *
     * @return $this
     */
    public function setContentTypeFormUrlencoded(): self
    {
        $this->addHeader('Content-Type', MediaType::FORM_URLENCODED);

        return $this;
    }

    /**
     * @param string|null $value
     *
     * @return $this
     */
    public function addIdempotencyHeader(?string $value): self
    {
        if (!empty($value)) {
            $this->addHeader(self::IDEMPOTENCY_HEADER, $value);
        }

        return $this;
    }

    /**
     * @param string|null $value
     *
     * @return $this
     */
    public function addForceRetryHeader(?string $value): self
    {
        if (!empty($value)) {
            $this->addHeader(self::FORCE_RETRY_HEADER, $value);
        }

        return $this;
    }

    /**
     * Adds the headers every request starts with
     *
     * @return $this
     */
    protected function addDefaultHeaders(): self
    {
        return $this->addHeader('User-agent', sprintf('payever PHP SDK v%s / cURL client', Engine::SDK_VERSION));
    }
}
