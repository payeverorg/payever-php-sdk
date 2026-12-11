<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Core\Exception\CommunicationException;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\Response;
use Payever\Tests\Unit\Payever\Core\Fake\OtherHostApiClient;
use Payever\Tests\Unit\Payever\Core\Fake\QueueTransport;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingLogger;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use Payever\Tests\Unit\Payever\Core\Fake\TestApiClient;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;

/**
 * Covers the shared part of every API client. It builds URLs and hands the requests to its connection.
 * Authorization, retry and logging are tested in the Connection tests.
 *
 * @see \Payever\Sdk\Core\ApiClient
 */
class ApiClientTest extends TestCase
{
    /** @var ClientConfiguration */
    private $configuration;

    /** @var RecordingConnection */
    private $connection;

    /** @var TestApiClient */
    private $client;

    protected function setUp(): void
    {
        $this->configuration = new ClientConfiguration('test-client-id', 'test-client-secret', 'test-business-uuid');
        $this->connection = new RecordingConnection($this->configuration);
        $this->client = new TestApiClient($this->connection);
    }

    public function testConnectionAndConfiguration()
    {
        $this->assertSame($this->connection, $this->client->getConnection());
        $this->assertSame($this->configuration, $this->client->getConfiguration());
    }

    public function testWithFailureLogLevelReturnsCopyWithOwnConnection()
    {
        $copy = $this->client->withFailureLogLevel(LogLevel::NOTICE);

        $this->assertInstanceOf(TestApiClient::class, $copy);
        $this->assertNotSame($this->client, $copy);
        $this->assertSame($this->connection, $this->client->getConnection());
        $this->assertNull($this->connection->failureLogLevel);
        $this->assertNotSame($this->connection, $copy->getConnection());
        $this->assertSame(LogLevel::NOTICE, $copy->getConnection()->failureLogLevel);
    }

    /**
     * The copy logs its failures at its own level and the original at the default level, with the same tokens.
     */
    public function testWithFailureLogLevelOnRealConnection()
    {
        $sender = new QueueTransport();
        $logger = new RecordingLogger();
        $client = new TestApiClient(new Connection($this->configuration, null, $logger, $sender));
        $sender->respondToken('shared-access')->respondError(500, 'Server error')->respondError(500, 'Server error');

        foreach ([$client->withFailureLogLevel(LogLevel::NOTICE), $client] as $target) {
            try {
                $target->getToken(OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
                $target->getConnection()->send(
                    RequestBuilder::get('https://example.test/api')->build(),
                    OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
                );
                $this->fail('Exception expected');
            } catch (CommunicationException $exception) {
                // Expected.
            }
        }

        $this->assertSame([], $sender->queue);
        $this->assertSame([LogLevel::NOTICE, LogLevel::CRITICAL], $logger->failureLevels());
    }

    public function testSendAndFetchPassTheScopeToTheConnection()
    {
        $request = RequestBuilder::get('https://example.test/api')->build();
        $expected = new Response();
        $this->connection->executeQueue[] = $expected;
        $this->connection->fetchQueue[] = 'raw-content';

        $this->assertSame($expected, $this->client->callSend($request, OauthTokenInterface::SCOPE_PAYMENT_INFO));
        $this->assertSame('raw-content', $this->client->callFetch($request));

        $this->assertSame([$request], $this->connection->executed);
        $this->assertSame([$request], $this->connection->fetched);
        $this->assertSame([OauthTokenInterface::SCOPE_PAYMENT_INFO, null], $this->connection->scopes);
    }

    public function testDownloadIsPassedToTheConnection()
    {
        $this->client->callDownload('https://files.example.test/file.png', '/tmp/file.png');

        $this->assertSame([['https://files.example.test/file.png', '/tmp/file.png']], $this->connection->downloaded);
    }

    public function testGetTokenIsPassedToTheConnection()
    {
        $this->assertSame('test-token', $this->client->getToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT)->getAccessToken());
        $this->client->getToken();

        $this->assertSame(
            [OauthTokenInterface::SCOPE_CREATE_PAYMENT, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS],
            $this->connection->tokenScopes
        );
    }

    /**
     * Clients for other payever hosts (widgets, plugins) override the URL_* constants. Their endpoints use
     * the override, while authentication stays on the proxy.
     */
    public function testUrlOverrideIsUsedForEndpointsButNotForAuthentication()
    {
        $sender = new QueueTransport();
        $sender->respondToken('new-access')->respond();
        $client = new OtherHostApiClient(new Connection($this->configuration, null, null, $sender));

        $client->callSend(
            RequestBuilder::get($client->callUrl('api/resource'))->build(),
            OauthTokenInterface::SCOPE_PAYMENT_ACTIONS
        );

        $this->assertSame(ApiClient::URL_LIVE . 'oauth/v2/token', $sender->sent[0]->getUrl());
        $this->assertSame(OtherHostApiClient::URL_LIVE . 'api/resource', $sender->sent[1]->getUrl());
    }

    /**
     * @dataProvider urlDataProvider
     */
    public function testUrlResolvesBaseUrlOfTheApiMode(
        string $mode,
        string $sandboxUrl,
        string $liveUrl,
        string $expected
    ) {
        $this->configuration->setApiMode($mode);
        $sandboxUrl && $this->configuration->setCustomSandboxUrl($sandboxUrl);
        $liveUrl && $this->configuration->setCustomLiveUrl($liveUrl);

        $this->assertSame($expected, $this->client->callUrl('api/payment/{paymentId}', 'a/b'));
    }

    /**
     * @return array
     */
    public static function urlDataProvider(): array
    {
        return [
            'live default' => [
                ClientConfigurationInterface::API_MODE_LIVE,
                '',
                '',
                ApiClient::URL_LIVE . 'api/payment/a%2Fb',
            ],
            'sandbox default' => [
                ClientConfigurationInterface::API_MODE_SANDBOX,
                '',
                '',
                ApiClient::URL_SANDBOX . 'api/payment/a%2Fb',
            ],
            'custom live without trailing slash' => [
                ClientConfigurationInterface::API_MODE_LIVE,
                'https://sandbox.example.test/',
                'https://live.example.test',
                'https://live.example.test/api/payment/a%2Fb',
            ],
            'custom sandbox' => [
                ClientConfigurationInterface::API_MODE_SANDBOX,
                'https://sandbox.example.test/',
                'https://live.example.test/',
                'https://sandbox.example.test/api/payment/a%2Fb',
            ],
            'custom url of the other mode is ignored' => [
                ClientConfigurationInterface::API_MODE_SANDBOX,
                '',
                'https://live.example.test/',
                ApiClient::URL_SANDBOX . 'api/payment/a%2Fb',
            ],
            'custom live with path' => [
                ClientConfigurationInterface::API_MODE_LIVE,
                '',
                'https://live.example.test/proxy/',
                'https://live.example.test/proxy/api/payment/a%2Fb',
            ],
        ];
    }

    public function testUrlFollowsConfigurationChanges()
    {
        $this->assertSame(ApiClient::URL_LIVE . 'api', $this->client->callUrl('api'));

        $this->configuration->setApiMode(ClientConfigurationInterface::API_MODE_SANDBOX);

        $this->assertSame(ApiClient::URL_SANDBOX . 'api', $this->client->callUrl('api'));
    }

    /**
     * A client only builds requests. It has no HTTP client, logger or token storage of its own.
     */
    public function testHasNoTransportLoggerOrTokenStorage()
    {
        $class = new \ReflectionClass(ApiClient::class);

        $this->assertSame(['connection'], array_map(static function (\ReflectionProperty $property): string {
            return $property->getName();
        }, $class->getProperties()));
        foreach (['setConfiguration', 'setHttpClient', 'getHttpClient', 'setLogger', 'getLogger'] as $name) {
            $this->assertFalse(method_exists(ApiClient::class, $name), $name);
        }
    }
}
