<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\HttpSenderInterface;
use Payever\Sdk\Core\Http\Client\HttpRequest;
use Payever\Sdk\Core\Http\Client\HttpResponse;

/**
 * Transport for unit tests. Records the requests and answers send() and download() from one queue, in call order.
 * An exception in the queue is thrown instead of returned. An empty queue fails the test.
 * A download writes the body of the queued response to the stream.
 */
class QueueTransport implements HttpSenderInterface
{
    /**
     * Queued responses (HttpResponse) or exceptions (\Exception).
     *
     * @var array
     */
    public $queue = [];

    /** @var HttpRequest[] */
    public $sent = [];

    /** @var HttpRequest[] */
    public $downloaded = [];

    public function send(HttpRequest $request): HttpResponse
    {
        $this->sent[] = $request;

        return $this->next('send');
    }

    public function download(HttpRequest $request, $stream): HttpResponse
    {
        $this->downloaded[] = $request;
        $response = $this->next('download');
        fwrite($stream, $response->getBody());

        return (new HttpResponse())->setStatusCode($response->getStatusCode());
    }

    public function respond(int $statusCode = 200, string $body = '{}'): self
    {
        $this->queue[] = (new HttpResponse())->setStatusCode($statusCode)->setBody($body);

        return $this;
    }

    /**
     * Queues an answer of the payever API with a JSON "message", e.g. respondError(403, 'Forbidden').
     */
    public function respondError(int $statusCode, string $message): self
    {
        return $this->respond($statusCode, json_encode(['message' => $message]));
    }

    public function respondToken(
        string $accessToken,
        string $scope = OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
    ): self {
        return $this->respond(200, json_encode([
            'access_token' => $accessToken,
            'refresh_token' => $accessToken . '-refresh',
            'expires_in' => 86400,
            'scope' => $scope,
            'token_type' => 'bearer',
        ]));
    }

    public function throwException(\Exception $exception): self
    {
        $this->queue[] = $exception;

        return $this;
    }

    /**
     * Returns the fields of a sent form. These are the array of a multipart body (e.g. of a token request)
     * or a parsed form-encoded body.
     */
    public function sentForm(int $index): array
    {
        $body = $this->sent[$index]->getBody();
        if (is_array($body)) {
            return $body;
        }
        parse_str((string) $body, $fields);

        return $fields;
    }

    private function next(string $method): HttpResponse
    {
        if (!$this->queue) {
            throw new \LogicException(sprintf('Unexpected %s() call', $method));
        }

        $next = array_shift($this->queue);
        if ($next instanceof \Exception) {
            throw $next;
        }

        return $next;
    }
}
