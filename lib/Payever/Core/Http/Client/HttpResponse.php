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

/**
 * HTTP response received by an HTTP sender. Holds the status code and the raw body.
 */
class HttpResponse
{
    /** @var int */
    private $statusCode = 0;

    /** @var string */
    private $body = '';

    /**
     * @param int $statusCode
     *
     * @return $this
     */
    public function setStatusCode(int $statusCode): self
    {
        $this->statusCode = $statusCode;

        return $this;
    }

    /**
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @param string $body
     *
     * @return $this
     */
    public function setBody(string $body): self
    {
        $this->body = $body;

        return $this;
    }

    /**
     * @return string Empty for downloads, as their body is written to the file.
     */
    public function getBody(): string
    {
        return $this->body;
    }
}
