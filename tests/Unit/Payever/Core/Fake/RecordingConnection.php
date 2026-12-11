<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\ClientConfiguration;

/**
 * Connection for API client tests. Records the requests with their token scope and answers from queues.
 * An exception in a queue is thrown instead of returned. An empty send() or fetch() queue fails the test.
 * download() only records its arguments.
 */
class RecordingConnection implements ConnectionInterface
{
    /**
     * Responses (or exceptions) for send().
     *
     * @var array
     */
    public $executeQueue = [];

    /**
     * Strings (or exceptions) for fetch().
     *
     * @var array
     */
    public $fetchQueue = [];

    /**
     * Requests of send().
     *
     * @var RequestInterface[]
     */
    public $executed = [];

    /**
     * Requests of fetch().
     *
     * @var RequestInterface[]
     */
    public $fetched = [];

    /**
     * Token scope per send() or fetch() call, in call order.
     *
     * @var array
     */
    public $scopes = [];

    /**
     * [fileUrl, savePath] per download() call.
     *
     * @var array
     */
    public $downloaded = [];

    /**
     * Scopes of getToken() calls.
     *
     * @var string[]
     */
    public $tokenScopes = [];

    /**
     * Access token of every getToken() result.
     *
     * @var string
     */
    public $accessToken = 'test-token';

    /** @var string|null */
    public $failureLogLevel;

    /** @var ClientConfigurationInterface */
    private $configuration;

    public function __construct(?ClientConfigurationInterface $configuration = null)
    {
        $this->configuration = $configuration ?? new ClientConfiguration();
    }

    public function getConfiguration(): ClientConfigurationInterface
    {
        return $this->configuration;
    }

    /**
     * Returns a token of the scope with $accessToken.
     */
    public function getToken(string $scope): OauthTokenInterface
    {
        $this->tokenScopes[] = $scope;

        return (new OauthToken())->setAccessToken($this->accessToken)->setScope($scope)->setUpdatedAt(time());
    }

    public function send(RequestInterface $request, ?string $scope = null): ResponseInterface
    {
        $this->executed[] = $request;
        $this->scopes[] = $scope;

        return $this->next($this->executeQueue, 'send');
    }

    public function fetch(RequestInterface $request, ?string $scope = null): string
    {
        $this->fetched[] = $request;
        $this->scopes[] = $scope;

        return $this->next($this->fetchQueue, 'fetch');
    }

    public function download(string $fileUrl, string $savePath): void
    {
        $this->downloaded[] = [$fileUrl, $savePath];
    }

    public function setFailureLogLevel(string $logLevel): void
    {
        $this->failureLogLevel = $logLevel;
    }

    /**
     * @param array  $queue
     * @param string $method
     *
     * @return mixed
     */
    private function next(array &$queue, string $method)
    {
        if (!$queue) {
            throw new \LogicException(sprintf('Unexpected %s() call', $method));
        }

        $next = array_shift($queue);
        if ($next instanceof \Exception) {
            throw $next;
        }

        return $next;
    }
}
