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

use Payever\Sdk\Core\Http\Request;

/**
 * Encoded HTTP request passed to an HTTP sender. It contains no payever-specific logic.
 */
class HttpRequest
{
    /** @var string */
    private $method = Request::METHOD_GET;

    /** @var string */
    private $url = '';

    /** @var string[] Header values by name. */
    private $headers = [];

    /** @var string|array|null */
    private $body;

    /** @var string */
    private $protocolVersion = Request::HTTP_VERSION_1_1;

    /**
     * @param string $method
     *
     * @return $this
     */
    public function setMethod(string $method): self
    {
        $this->method = $method;

        return $this;
    }

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * @param string $url The full URL, including the query string.
     *
     * @return $this
     */
    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * @param string[] $headers Header values by name.
     *
     * @return $this
     */
    public function setHeaders(array $headers): self
    {
        $this->headers = $headers;

        return $this;
    }

    /**
     * @return string[] Header values by name.
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @param string|array|null $body Encoded body. An array is sent as multipart/form-data fields.
     *
     * @return $this
     */
    public function setBody($body): self
    {
        $this->body = $body;

        return $this;
    }

    /**
     * @return string|array|null
     */
    public function getBody()
    {
        return $this->body;
    }

    /**
     * @param string $protocolVersion Protocol version, e.g. '1.1'.
     *
     * @return $this
     */
    public function setProtocolVersion(string $protocolVersion): self
    {
        $this->protocolVersion = $protocolVersion;

        return $this;
    }

    /**
     * @return string
     */
    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }
}
