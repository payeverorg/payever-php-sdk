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
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Helper\LogHelper;
use Psr\Log\LoggerInterface;

/**
 * Sends a single request: encodes it, decodes the response and logs both at debug level with secrets masked.
 * Tokens, retries and failure logging are handled by Connection.
 *
 * @internal Used by Connection and OauthTokenProvider.
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class HttpClient
{
    /** @var HttpSenderInterface */
    private $sender;

    /** @var LoggerInterface */
    private $logger;

    /** @var RequestEncoder */
    private $encoder;

    /** @var ResponseDecoder */
    private $decoder;

    /**
     * @param HttpSenderInterface $sender
     * @param LoggerInterface     $logger
     */
    public function __construct(HttpSenderInterface $sender, LoggerInterface $logger)
    {
        $this->sender = $sender;
        $this->logger = $logger;
        $this->encoder = new RequestEncoder();
        $this->decoder = new ResponseDecoder();
    }

    /**
     * @param LoggerInterface $logger
     *
     * @return void
     */
    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    /**
     * Sends the request and decodes the response.
     *
     * @param RequestInterface $request
     *
     * @return ResponseInterface
     *
     * @throws \Exception
     */
    public function execute(RequestInterface $request): ResponseInterface
    {
        return $this->decoder->decode($request, $this->transmit($request));
    }

    /**
     * Sends the request and returns the raw response body.
     *
     * @param RequestInterface $request
     *
     * @return string
     *
     * @throws \Exception
     */
    public function fetch(RequestInterface $request): string
    {
        return $this->decoder->body($this->transmit($request));
    }

    /**
     * Downloads the file and writes it to the stream.
     *
     * @param string   $fileUrl
     * @param resource $stream   Stream open for writing.
     * @param string   $savePath Path where the file is saved. It is used for logging only.
     *
     * @return void
     *
     * @throws \Exception
     */
    public function download(string $fileUrl, $stream, string $savePath): void
    {
        $this->logger->debug(sprintf('HTTP download Request %s %s', LogHelper::mask($fileUrl), $savePath));

        $httpResponse = $this->sender->download((new HttpRequest())->setUrl($fileUrl), $stream);

        $this->logger->debug(
            sprintf('HTTP Download Response %s', $savePath),
            ['httpCode' => $httpResponse->getStatusCode()]
        );
        $this->decoder->assertDownloaded($httpResponse);
    }

    /**
     * Encodes and sends the request. Logs the request and the response at debug level.
     *
     * @param RequestInterface $request
     *
     * @return HttpResponse
     *
     * @throws \Exception
     */
    private function transmit(RequestInterface $request): HttpResponse
    {
        $httpRequest = $this->encoder->encode($request);
        $logUrl = LogHelper::mask((string) $request->getUrl());

        $this->logger->debug(
            sprintf('HTTP Request %s %s', $request->getMethod(), $logUrl),
            LogHelper::mask(['headers' => $request->getHeaders(), 'body' => $request->toArray()])
        );

        $httpResponse = $this->sender->send($httpRequest);

        $this->logger->debug(
            sprintf('HTTP Response %s %s', $request->getMethod(), $logUrl),
            ['httpCode' => $httpResponse->getStatusCode(), 'body' => LogHelper::mask($httpResponse->getBody())]
        );

        return $httpResponse;
    }
}
