<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * Interface describes functions of RequestInterface
 */
interface RequestInterface
{
    public const METHOD_GET     = 'GET';
    public const METHOD_POST    = 'POST';
    public const METHOD_PUT     = 'PUT';
    public const METHOD_PATCH   = 'PATCH';
    public const METHOD_DELETE  = 'DELETE';

    public const HTTP_VERSION_1_0 = '1.0';
    public const HTTP_VERSION_1_1 = '1.1';
    public const HTTP_VERSION_2_0 = '2.0';

    public const PROTOCOL_VERSIONS = [
        self::HTTP_VERSION_1_0,
        self::HTTP_VERSION_1_1,
        self::HTTP_VERSION_2_0,
    ];

    /**
     * Returns URL
     *
     * @return string|null
     */
    public function getUrl(): ?string;

    /**
     * Sets URL
     *
     * @param string|null $url
     *
     * @return $this
     */
    public function setUrl(?string $url): RequestInterface;

    /**
     * Returns Http method used
     *
     * @return string
     */
    public function getMethod(): string;

    /**
     * Sets Http Method
     *
     * @param string $method One of getMethods().
     *
     * @return $this
     *
     * @throws \InvalidArgumentException If the HTTP method is not supported.
     */
    public function setMethod(string $method): RequestInterface;

    /**
     * Get Protocol version
     *
     * @return string One of self::PROTOCOL_VERSIONS, e.g. '1.1'.
     */
    public function getProtocolVersion(): string;

    /**
     * Set Protocol Version
     *
     * @param string $protocolVersion One of self::PROTOCOL_VERSIONS, e.g. '1.1'.
     *
     * @return $this
     *
     * @throws \InvalidArgumentException If the protocol version is not supported.
     */
    public function setProtocolVersion(string $protocolVersion): RequestInterface;

    /**
     * Returns the headers.
     *
     * @return array<string, string|null> Header values by name.
     */
    public function getHeaders(): array;

    /**
     * Adds a header, replacing any header of the same name in any letter case
     *
     * @param string      $name
     * @param string|null $value
     *
     * @return $this
     */
    public function addHeader(string $name, ?string $value = null): RequestInterface;

    /**
     * Removes the header with the given name, in any letter case
     *
     * @param string $name
     *
     * @return $this
     */
    public function removeHeader(string $name): RequestInterface;

    /**
     * Returns RequestInterface Entity used
     *
     * @return RequestEntity
     */
    public function getRequestEntity(): RequestEntity;

    /**
     * Sets RequestInterface Entity
     *
     * @param RequestEntity $requestEntity
     *
     * @return $this
     */
    public function setRequestEntity(RequestEntity $requestEntity): RequestInterface;

    /**
     * Returns ResponseInterface Entity used
     *
     * @return ResponseEntity
     */
    public function getResponseEntity(): ResponseEntity;

    /**
     * Sets ResponseInterface Entity
     *
     * @param ResponseEntity $responseEntity
     *
     * @return $this
     */
    public function setResponseEntity(ResponseEntity $responseEntity): RequestInterface;

    /**
     * Returns the Content-Type media type, lower-cased and without parameters such as charset.
     *
     * @return string|null Null if no Content-Type header is set.
     */
    public function getMediaType(): ?string;

    /**
     * Validates instance
     *
     * @return bool
     */
    public function validate(): bool;

    /**
     * Returns params array
     *
     * @return array
     */
    public function toArray(): array;

    /**
     * Returns available Http Methods
     *
     * @return array
     */
    public static function getMethods(): array;
}
