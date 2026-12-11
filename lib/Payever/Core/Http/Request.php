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

use InvalidArgumentException;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Enum\MediaType;
use Payever\Sdk\Core\Helper\StringHelper;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * This class represents Request
 * The Request class handles HTTP request details such as headers, parameters, and URLs.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class Request implements RequestInterface
{
    /** @var null|string $url */
    protected $url;

    /** @var string $method */
    protected $method = self::METHOD_GET;

    /** @var array $headers */
    protected $headers = [];

    /** @var string $protocolVersion */
    protected $protocolVersion = self::HTTP_VERSION_1_1;

    /** @var RequestEntity $requestEntity */
    protected $requestEntity;

    /** @var ResponseEntity $responseEntity */
    protected $responseEntity;

    /**
     * Starts with empty request and response entities
     */
    public function __construct()
    {
        $this->requestEntity = new RequestEntity();
        $this->responseEntity = new ResponseEntity();
    }

    /**
     * {@inheritdoc}
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * {@inheritdoc}
     */
    public function setUrl(?string $url): RequestInterface
    {
        $this->url = $url;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * {@inheritdoc}
     *
     * @throws InvalidArgumentException If the HTTP method is not supported.
     */
    public function setMethod(string $method = self::METHOD_GET): RequestInterface
    {
        $this->method = self::assertMethod($method);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getProtocolVersion(): string
    {
        return $this->protocolVersion;
    }

    /**
     * {@inheritdoc}
     */
    public function setProtocolVersion(string $protocolVersion): RequestInterface
    {
        if (!in_array($protocolVersion, self::PROTOCOL_VERSIONS, true)) {
            throw new InvalidArgumentException(sprintf('Unsupported HTTP protocol version "%s"', $protocolVersion));
        }

        $this->protocolVersion = $protocolVersion;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * {@inheritdoc}
     */
    public function addHeader(string $name, ?string $value = null): RequestInterface
    {
        $this->removeHeader($name);
        $this->headers[$name] = $value;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function removeHeader(string $name): RequestInterface
    {
        $storedName = $this->findHeaderName($name);
        if ($storedName !== null) {
            unset($this->headers[$storedName]);
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getRequestEntity(): RequestEntity
    {
        return $this->requestEntity;
    }

    /**
     * {@inheritdoc}
     */
    public function setRequestEntity(RequestEntity $requestEntity): RequestInterface
    {
        $this->requestEntity = $requestEntity;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getResponseEntity(): ResponseEntity
    {
        return $this->responseEntity;
    }

    /**
     * {@inheritdoc}
     */
    public function setResponseEntity(ResponseEntity $responseEntity): RequestInterface
    {
        $this->responseEntity = $responseEntity;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getMediaType(): ?string
    {
        foreach ($this->headers as $name => $value) {
            if (strcasecmp((string) $name, 'Content-Type') === 0 && $value !== null) {
                return strtolower(trim(explode(';', $value, 2)[0]));
            }
        }

        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validate(): bool
    {
        return $this->getRequestEntity()->isValid();
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(): array
    {
        $array = $this->getRequestEntity()->toArray();

        if (in_array($this->getMediaType(), MediaType::bodyEncoded(), true)) {
            return $array;
        }

        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = StringHelper::jsonEncode($value);
            }
        }

        return $array;
    }

    /**
     * {@inheritdoc}
     */
    public static function getMethods(): array
    {
        return [
            self::METHOD_GET,
            self::METHOD_POST,
            self::METHOD_PUT,
            self::METHOD_PATCH,
            self::METHOD_DELETE,
        ];
    }

    /**
     * Checks that the HTTP method is one of getMethods().
     *
     * @param string $method Case-insensitive method name, e.g. "delete".
     *
     * @return string The method in upper case.
     *
     * @throws InvalidArgumentException If the HTTP method is not supported.
     */
    public static function assertMethod(string $method): string
    {
        $method = strtoupper($method);

        if (!in_array($method, self::getMethods(), true)) {
            throw new InvalidArgumentException(sprintf(
                'HTTP method "%s" is not supported, use one of: %s',
                $method,
                implode(', ', self::getMethods())
            ));
        }

        return $method;
    }

    /**
     * Returns the stored name of a header, matched case-insensitively
     *
     * @param string $name
     *
     * @return string|null Null if no such header is stored.
     */
    protected function findHeaderName(string $name): ?string
    {
        foreach (array_keys($this->headers) as $storedName) {
            if (strcasecmp((string) $storedName, $name) === 0) {
                return (string) $storedName;
            }
        }

        return null;
    }
}
