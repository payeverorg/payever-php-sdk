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
 * Thrown when an API call fails with an error response (ApiException) or no response (TransportException).
 * Use getHttpCode() and TransportException::getCurlErrorCode(); getCode() is kept for compatibility only.
 */
class CommunicationException extends \UnexpectedValueException implements PayeverException
{
    /**
     * HTTP status code when it differs from the exception code.
     *
     * @var int|null
     */
    private $httpCode;

    /**
     * Sets the HTTP status code when the exception code is not one, e.g. a cURL error number.
     *
     * @param int $httpCode
     *
     * @return self
     */
    public function setHttpCode(int $httpCode): self
    {
        $this->httpCode = $httpCode;

        return $this;
    }

    /**
     * Returns the HTTP status code, or 0 when no response was received.
     * Falls back to the exception code unless the status was set explicitly.
     *
     * @return int
     */
    public function getHttpCode(): int
    {
        return $this->httpCode ?? $this->getCode();
    }

    /**
     * Whether sending the same request again may succeed.
     * Retry non-idempotent calls (create payment, refund, ship) only when an idempotency key was sent.
     *
     * @return bool
     */
    public function isRetryable(): bool
    {
        return false;
    }
}
