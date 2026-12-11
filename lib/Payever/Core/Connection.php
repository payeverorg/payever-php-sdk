<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Core
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core;

use Payever\Sdk\Core\Authorization\OauthTokenProvider;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Base\TokenStorageInterface;
use Payever\Sdk\Core\Base\HttpSenderInterface;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Exception\FileException;
use Payever\Sdk\Core\Helper\LogHelper;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\Client\HttpClient;
use Payever\Sdk\Core\Http\Client\CurlClient;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Psr\Log\NullLogger;

/**
 * Connection to the payever API, shared by all API clients of one credential set.
 *
 *   ApiClient (endpoints) -> Connection (token, 403 retry, failure log)
 *     -> HttpClient (encoding, debug log) -> HttpSenderInterface (HTTP)
 *
 * Its logger is the only one the SDK uses. A failed call is logged once, after the retry.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
final class Connection implements ConnectionInterface, LoggerAwareInterface
{
    private const FORBIDDEN_ERROR_CODE = 403;

    /** @var ClientConfigurationInterface */
    private $configuration;

    /** @var LoggerInterface */
    private $logger;

    /** @var OauthTokenProvider */
    private $tokenProvider;

    /** @var HttpClient Encodes, sends, decodes and logs at debug level. Also sends the token requests. */
    private $httpClient;

    /** @var string */
    private $failureLogLevel = LogLevel::CRITICAL;

    /**
     * @param ClientConfigurationInterface $configuration
     * @param TokenStorageInterface|null   $tokenStorage Where tokens are saved. If null, they are kept in memory only.
     * @param LoggerInterface|null         $logger       If null, nothing is logged.
     * @param HttpSenderInterface|null     $sender       If null, CurlClient is used.
     */
    public function __construct(
        ClientConfigurationInterface $configuration,
        ?TokenStorageInterface $tokenStorage = null,
        ?LoggerInterface $logger = null,
        ?HttpSenderInterface $sender = null
    ) {
        $this->configuration = $configuration;
        $this->logger = $logger ?? new NullLogger();
        $this->httpClient = new HttpClient($sender ?? new CurlClient(), $this->logger);
        $this->tokenProvider = new OauthTokenProvider($configuration, $this->httpClient, $tokenStorage);
    }

    /**
     * {@inheritdoc}
     */
    public function getConfiguration(): ClientConfigurationInterface
    {
        return $this->configuration;
    }

    /**
     * @return LoggerInterface
     */
    public function getLogger(): LoggerInterface
    {
        return $this->logger;
    }

    /**
     * {@inheritdoc}
     */
    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
        $this->httpClient->setLogger($logger);
    }

    /**
     * {@inheritdoc}
     */
    public function setFailureLogLevel(string $logLevel): void
    {
        $this->failureLogLevel = $logLevel;
    }

    /**
     * {@inheritdoc}
     */
    public function getToken(string $scope): OauthTokenInterface
    {
        try {
            return $this->tokenProvider->getToken($scope);
        } catch (\Exception $exception) {
            $this->logFailure($exception, ['scope' => $scope]);

            throw $exception;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function send(RequestInterface $request, ?string $scope = null): ResponseInterface
    {
        return $this->call($request, $scope, function () use ($request): ResponseInterface {
            return $this->httpClient->execute($request);
        });
    }

    /**
     * {@inheritdoc}
     */
    public function fetch(RequestInterface $request, ?string $scope = null): string
    {
        return $this->call($request, $scope, function () use ($request): string {
            return $this->httpClient->fetch($request);
        });
    }

    /**
     * {@inheritdoc}
     */
    public function download(string $fileUrl, string $savePath): void
    {
        try {
            $this->downloadFile($fileUrl, $savePath);
        } catch (\Exception $exception) {
            $this->logFailure(
                $exception,
                ['method' => Request::METHOD_GET, 'url' => $fileUrl, 'savePath' => $savePath]
            );

            throw $exception;
        }
    }

    /**
     * Runs one call of send() or fetch() and logs its failure once.
     *
     * @param RequestInterface $request
     * @param string|null      $scope
     * @param callable         $attempt Sends the request.
     *
     * @return mixed The result of the attempt.
     *
     * @throws \Exception
     */
    private function call(RequestInterface $request, ?string $scope, callable $attempt)
    {
        try {
            return $this->attemptAuthorized($request, $scope, $attempt);
        } catch (\Exception $exception) {
            $this->logFailure($exception, ['method' => $request->getMethod(), 'url' => $request->getUrl()]);

            throw $exception;
        }
    }

    /**
     * Sends the request with a token of the scope. After a 403 it gets a new token and sends the request
     * once more. Without a scope, the request is sent once as it is.
     *
     * @param RequestInterface $request
     * @param string|null      $scope
     * @param callable         $attempt Sends the request.
     *
     * @return mixed The result of the attempt.
     *
     * @throws \Exception
     */
    private function attemptAuthorized(RequestInterface $request, ?string $scope, callable $attempt)
    {
        $this->authorize($request, $scope);

        try {
            return $attempt();
        } catch (\Exception $exception) {
            if (!$this->isForbiddenWithScope($exception, $scope)) {
                throw $exception;
            }

            $this->tokenProvider->invalidate($scope);
            $this->authorize($request, $scope);

            return $attempt();
        }
    }

    /**
     * Adds the Authorization header with a token of the scope. Requests without a scope are sent as they are.
     *
     * @param RequestInterface $request
     * @param string|null      $scope
     *
     * @return void
     *
     * @throws \Exception
     */
    private function authorize(RequestInterface $request, ?string $scope): void
    {
        if ($scope === null) {
            return;
        }

        $this->configuration->assertLoaded();

        $accessToken = $this->tokenProvider->getToken($scope)->getAccessToken();
        $request->addHeader('Authorization', 'Bearer ' . $accessToken);
    }

    /**
     * Returns whether the exception is a 403 response from the API for an authorized request.
     *
     * @param \Exception  $exception
     * @param string|null $scope
     *
     * @return bool
     */
    private function isForbiddenWithScope(\Exception $exception, ?string $scope): bool
    {
        return $scope !== null
            && $exception instanceof ApiException
            && $exception->getHttpCode() === self::FORBIDDEN_ERROR_CODE;
    }

    /**
     * Downloads to a temporary file in the same directory (so rename() never crosses filesystems)
     * and moves it to the save path if the download succeeds.
     *
     * @param string $fileUrl
     * @param string $savePath
     *
     * @return void
     *
     * @throws FileException If the file cannot be written to the save path.
     * @throws \Exception
     */
    private function downloadFile(string $fileUrl, string $savePath): void
    {
        if (is_dir($savePath)) {
            throw new FileException('The save path cannot be a directory');
        }

        $tmpPath = $savePath . '.' . uniqid('', true) . '.part';
        $filePointer = fopen($tmpPath, 'wb');
        if (!$filePointer) {
            throw new FileException('File is not writable');
        }

        try {
            $this->httpClient->download($fileUrl, $filePointer, $savePath);

            fclose($filePointer);
            $filePointer = null;

            if (!rename($tmpPath, $savePath)) {
                throw new FileException('Could not move the downloaded file to the save path');
            }
        } finally {
            if ($filePointer) {
                fclose($filePointer);
            }
            if (is_file($tmpPath)) {
                unlink($tmpPath);
            }
        }
    }

    /**
     * Logs the failure of a call. The logged URL is the one of the call, even if its token request failed.
     *
     * @param \Exception $exception
     * @param array      $context
     *
     * @return void
     */
    private function logFailure(\Exception $exception, array $context): void
    {
        if (isset($context['url'])) {
            $context['url'] = LogHelper::mask($context['url']);
        }
        if ($exception instanceof CommunicationException) {
            $context['httpCode'] = $exception->getHttpCode();
        }

        $context['exception'] = get_class($exception);
        $context['trace'] = LogHelper::traceWithoutArguments($exception);

        $this->logger->log(
            $this->failureLogLevel,
            sprintf('HTTP Request failed: %s %s', $exception->getCode(), LogHelper::mask($exception->getMessage())),
            $context
        );
    }
}
