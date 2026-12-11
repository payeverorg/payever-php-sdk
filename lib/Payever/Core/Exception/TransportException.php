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
 * Thrown when no HTTP response is received (DNS, TLS, timeout, connection refused).
 * The request may still have reached payever.
 */
class TransportException extends CommunicationException
{
    /** @var int */
    private $curlErrorCode = 0;

    /**
     * @param int    $curlErrorCode cURL error number, or 0 when cURL could not be initialised.
     * @param string $message
     * @param int    $httpCode      HTTP status reported by cURL, or 0 when no response was received.
     *
     * @return self
     */
    public static function fromCurlError(int $curlErrorCode, string $message, int $httpCode = 0): self
    {
        $exception = new self($message, $curlErrorCode);
        $exception->curlErrorCode = $curlErrorCode;
        $exception->setHttpCode($httpCode);

        return $exception;
    }

    /**
     * @return int
     */
    public function getCurlErrorCode(): int
    {
        return $this->curlErrorCode;
    }

    /**
     * @return bool
     */
    public function isTimeout(): bool
    {
        return $this->curlErrorCode === CURLE_OPERATION_TIMEDOUT;
    }

    /**
     * {@inheritdoc}
     */
    public function isRetryable(): bool
    {
        return true;
    }
}
