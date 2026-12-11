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

use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Http\Client\HttpRequest;
use Payever\Sdk\Core\Http\Client\HttpResponse;

/**
 * Sends HTTP requests. CurlClient is the default; implement this interface to use another HTTP client.
 * Return HTTP error statuses as responses; throw TransportException only when no response is received.
 * The request body is a string, null, or an array of fields to send as multipart/form-data.
 */
interface HttpSenderInterface
{
    /**
     * @param HttpRequest $request
     *
     * @return HttpResponse
     *
     * @throws ConfigurationException If the sender cannot be set up for the request.
     * @throws TransportException If no HTTP response was received.
     */
    public function send(HttpRequest $request): HttpResponse;

    /**
     * Writes the response body to the stream.
     *
     * @param HttpRequest $request
     * @param resource    $stream Open for writing.
     *
     * @return HttpResponse The status code. The body is empty.
     *
     * @throws ConfigurationException If the sender cannot be set up for the request.
     * @throws TransportException If no HTTP response was received.
     */
    public function download(HttpRequest $request, $stream): HttpResponse;
}
