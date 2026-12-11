<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Exception
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Exception;

/**
 * Thrown when payever answers with an error: a non-2xx status, or a 2xx body that is not JSON or contains "error".
 */
class ApiException extends CommunicationException
{
    /** @var string|null */
    private $error;

    /** @var string|null */
    private $errorDescription;

    /** @var string */
    private $responseBody = '';

    /**
     * Creates the exception for a non-2xx response or a 2xx error body. The code is the HTTP status.
     *
     * @param int    $httpCode
     * @param string $body
     *
     * @return self
     */
    public static function fromResponse(int $httpCode, string $body): self
    {
        $data = json_decode($body, true);
        $data = is_array($data) ? $data : [];

        $error = isset($data['error']) ? self::stringify($data['error']) : null;
        $description = $data['error_description'] ?? $data['message'] ?? null;
        $description = $description !== null ? self::stringify($description) : null;

        $message = $description ?? ($body !== '' ? $body : sprintf('payever returned HTTP %d', $httpCode));
        if ($error !== null) {
            $message = sprintf('%s: %s', $error, $message ?: 'Unknown');
        }

        $exception = new self($message, $httpCode);
        $exception->setHttpCode($httpCode);
        $exception->error = $error;
        $exception->errorDescription = $description;
        $exception->responseBody = $body;

        return $exception;
    }

    /**
     * Creates the exception for a 2xx response whose body is not JSON, e.g. an HTML page from a proxy.
     *
     * @param int    $httpCode
     * @param string $body
     *
     * @return self
     */
    public static function fromInvalidBody(int $httpCode, string $body): self
    {
        $exception = new self('payever returned a response that is not JSON');
        $exception->setHttpCode($httpCode);
        $exception->responseBody = $body;

        return $exception;
    }

    /**
     * Returns the "error" field of the response, e.g. "invalid_grant".
     *
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error;
    }

    /**
     * Returns the "error_description" or "message" field of the response.
     *
     * @return string|null
     */
    public function getErrorDescription(): ?string
    {
        return $this->errorDescription;
    }

    /**
     * Returns the raw response body. Use it for logs only, as it may contain personal data.
     *
     * @return string
     */
    public function getResponseBody(): string
    {
        return $this->responseBody;
    }

    /**
     * @return bool
     */
    public function isAuthenticationError(): bool
    {
        return in_array($this->getHttpCode(), [401, 403], true);
    }

    /**
     * @return bool
     */
    public function isClientError(): bool
    {
        return $this->getHttpCode() >= 400 && $this->getHttpCode() < 500;
    }

    /**
     * @return bool
     */
    public function isServerError(): bool
    {
        return $this->getHttpCode() >= 500;
    }

    /**
     * Returns true for rate limiting and temporary gateway errors.
     *
     * {@inheritdoc}
     */
    public function isRetryable(): bool
    {
        return in_array($this->getHttpCode(), [429, 502, 503, 504], true);
    }

    /**
     * @param mixed $value
     *
     * @return string
     */
    private static function stringify($value): string
    {
        return is_array($value) || is_object($value) ? (string) json_encode($value) : (string) $value;
    }
}
