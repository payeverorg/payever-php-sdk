<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Authorization\OauthToken;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingLogger;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingTokenStorage;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use Psr\Log\NullLogger;

/**
 * Covers construction, getToken(), the token storage and the failure logging of Connection.
 * Authorization and the 403 retry are in ConnectionAuthorizationTest, encoding and decoding in ConnectionHttpTest.
 *
 * @see \Payever\Sdk\Core\Connection
 *
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class ConnectionTest extends TestCase
{
    /** @var ClientConfiguration */
    private $configuration;

    /** @var RecordingTokenStorage */
    private $tokens;

    /** @var QueueTransport */
    private $sender;

    /** @var RecordingLogger */
    private $logger;

    protected function setUp(): void
    {
        $this->configuration = new ClientConfiguration('test-client-id', 'test-client-secret', 'test-business-uuid');
        $this->tokens = new RecordingTokenStorage();
        $this->sender = new QueueTransport();
        $this->logger = new RecordingLogger();
    }

    public function testDefaults()
    {
        $connection = new Connection($this->configuration);

        $this->assertSame($this->configuration, $connection->getConfiguration());
        $this->assertInstanceOf(NullLogger::class, $connection->getLogger());
        // The default sender (CurlClient) is exercised over real HTTP in ConnectionDownloadTest.
    }

    public function testGivenLoggerAndTransport()
    {
        $connection = $this->createConnection();

        $this->assertSame($this->logger, $connection->getLogger());

        $this->sender->respondToken('new-access');
        $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertCount(1, $this->sender->sent, 'the request goes through the given transport');
        $this->assertNotEmpty($this->logger->records, 'the HTTP client logs to the given logger');
    }

    /**
     * Requests after setLogger() log to the new logger only, including the HTTP client's debug lines.
     */
    public function testSetLoggerIsUsedForLaterRequests()
    {
        $connection = $this->createConnection();
        $logger = new RecordingLogger();

        $connection->setLogger($logger);
        $this->sender->respondToken('new-access');
        $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame($logger, $connection->getLogger());
        $this->assertNotEmpty($logger->records);
        $this->assertSame([], $this->logger->records, 'the old logger gets nothing');
    }

    public function testGetTokenObtainsAndStoresToken()
    {
        $connection = $this->createConnection();
        $this->sender->respondToken('new-access');

        $token = $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame('new-access', $token->getAccessToken());
        $this->assertSame(
            'new-access',
            $this->tokens->storedToken($this->key(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS))->getAccessToken(),
            'the token is saved through the given token storage'
        );
        $this->assertSame(
            'new-access',
            $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS)->getAccessToken(),
            'the stored token is reused'
        );
        $this->assertCount(1, $this->sender->sent);
        $this->assertSame(ApiClient::URL_LIVE . 'oauth/v2/token', $this->sender->sent[0]->getUrl());
        $this->assertSame(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, $this->sender->sentForm(0)['scope']);
    }

    /**
     * Connections sharing one token storage (e.g. several connections of a plugin in one request)
     * keep each other's tokens.
     */
    public function testConnectionsSharingTokenStorageKeepEachOthersTokens()
    {
        $this->storeToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT, 'create-access');
        $first = $this->createConnection();
        $second = $this->createConnection();
        // Both connections load the token data before either of them saves.
        $first->getToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT);
        $second->getToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT);

        $this->sender->respondToken('actions-access');
        $first->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
        $this->sender->respondToken('info-access', OauthTokenInterface::SCOPE_PAYMENT_INFO);
        $second->getToken(OauthTokenInterface::SCOPE_PAYMENT_INFO);

        $this->assertSame(
            [
                $this->key(OauthTokenInterface::SCOPE_CREATE_PAYMENT),
                $this->key(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS),
                $this->key(OauthTokenInterface::SCOPE_PAYMENT_INFO),
            ],
            array_keys($this->tokens->stored)
        );
    }

    public function testDefaultsToInMemoryTokenStorage()
    {
        $connection = new Connection($this->configuration, null, null, $this->sender);
        $this->sender->respondToken('new-access');

        $token = $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);

        $this->assertSame($token, $connection->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS));
        $this->assertCount(1, $this->sender->sent, 'the token is kept in memory');
    }

    public function testFailureIsLoggedOnceWithCallDetails()
    {
        $connection = $this->createConnection();
        $this->sender->respond(404, '{"error":"not_found","error_description":"Payment not found"}');

        try {
            $connection->send(RequestBuilder::post('https://example.test/api?token=secret-token')->build());
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            // Expected.
        }

        $this->assertCount(1, $this->logger->failures());
        list($level, $message, $context) = $this->logger->failures()[0];
        $this->assertSame(LogLevel::CRITICAL, $level);
        $this->assertSame('HTTP Request failed: 404 not_found: Payment not found', $message);
        $this->assertSame('POST', $context['method']);
        $this->assertSame('https://example.test/api?token=*******', $context['url']);
        $this->assertSame(404, $context['httpCode']);
        $this->assertSame(ApiException::class, $context['exception']);
        $this->assertArrayHasKey('trace', $context);
    }

    public function testOtherFailureIsLoggedWithoutHttpCode()
    {
        $connection = $this->createConnection();
        $this->sender->throwException(new \RuntimeException('Something broke'));

        try {
            $connection->fetch(RequestBuilder::get('https://example.test/api')->build());
            $this->fail('Exception expected');
        } catch (\RuntimeException $exception) {
            // Expected.
        }

        $context = $this->logger->failures()[0][2];
        $this->assertSame(\RuntimeException::class, $context['exception']);
        $this->assertArrayNotHasKey('httpCode', $context);
    }

    public function testFailureLogLevel()
    {
        $connection = $this->createConnection();
        $connection->setFailureLogLevel(LogLevel::ERROR);
        $this->sender->respondError(500, 'Server error');

        try {
            $connection->send(RequestBuilder::get('https://example.test/api')->build());
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            // Expected.
        }

        $this->assertSame([LogLevel::ERROR], $this->logger->failureLevels());
    }

    /**
     * A 403 that the retry with a new token fixes is not a failure of the call.
     */
    public function testRecovered403IsNotLogged()
    {
        $connection = $this->createConnection();
        $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, 'old-access');
        $this->sender->respondError(403, 'Forbidden')->respondToken('fresh-access')->respond();

        $connection->send(
            RequestBuilder::get('https://example.test/api')->build(),
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
        );

        $this->assertSame([], $this->logger->failures());
    }

    /**
     * Only the final failure is logged, at the level of the connection.
     */
    public function testFailedRetryIsLoggedOnce()
    {
        $connection = $this->createConnection();
        $connection->setFailureLogLevel(LogLevel::WARNING);
        $this->storeToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS, 'old-access');
        $this->sender->respondError(403, 'Forbidden')
            ->respondToken('fresh-access')
            ->respondError(403, 'Forbidden again');

        try {
            $connection->send(
                RequestBuilder::get('https://example.test/api')->build(),
                OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
            );
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            $this->assertSame('Forbidden again', $exception->getMessage());
        }

        $this->assertSame([LogLevel::WARNING], $this->logger->failureLevels());
        $this->assertSame('HTTP Request failed: 403 Forbidden again', $this->logger->failures()[0][1]);
    }

    /**
     * A failed token request inside a call is logged once, with the URL of the call.
     */
    public function testFailedTokenRequestInsideCallIsLoggedOnce()
    {
        $connection = $this->createConnection();
        $this->sender->respond(400, '{"error":"invalid_client"}');

        try {
            $connection->send(
                RequestBuilder::get('https://example.test/api')->build(),
                OauthToken::SCOPE_PAYMENT_ACTIONS
            );
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            // Expected.
        }

        $this->assertCount(1, $this->logger->failures());
        $this->assertSame('https://example.test/api', $this->logger->failures()[0][2]['url']);
    }

    public function testGetTokenFailureIsLoggedWithScope()
    {
        $connection = $this->createConnection();
        $this->sender->respond(400, '{"error":"invalid_client"}');

        try {
            $connection->getToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            // Expected.
        }

        $this->assertCount(1, $this->logger->failures());
        $context = $this->logger->failures()[0][2];
        $this->assertSame(OauthTokenInterface::SCOPE_CREATE_PAYMENT, $context['scope']);
        $this->assertSame(400, $context['httpCode']);
        $this->assertArrayNotHasKey('url', $context);
    }

    public function testDownloadFailureIsLoggedWithContext()
    {
        $connection = $this->createConnection();
        $connection->setFailureLogLevel(LogLevel::WARNING);
        $this->sender->respond(404, '');
        $savePath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_conn_' . uniqid('', true) . '.pdf';

        try {
            $connection->download('https://example.test/file?token=download-token', $savePath);
            $this->fail('Exception expected');
        } catch (CommunicationException $exception) {
            // Expected.
        }

        $this->assertFalse(file_exists($savePath));
        $this->assertSame([LogLevel::WARNING], $this->logger->failureLevels());
        $context = $this->logger->failures()[0][2];
        $this->assertSame('GET', $context['method']);
        $this->assertSame('https://example.test/file?token=*******', $context['url']);
        $this->assertSame($savePath, $context['savePath']);
        $this->assertSame(404, $context['httpCode']);
    }

    private function createConnection(): Connection
    {
        return new Connection($this->configuration, $this->tokens, $this->logger, $this->sender);
    }

    private function key(string $scope): string
    {
        return md5($this->configuration->getHash() . $scope);
    }

    private function storeToken(string $scope, string $accessToken): void
    {
        $token = new OauthToken();
        $token->setAccessToken($accessToken)
            ->setRefreshToken($accessToken . '-refresh')
            ->setScope($scope)
            ->setUpdatedAt(time() - 60);
        $this->tokens->storeToken($this->key($scope), $token);
    }
}
