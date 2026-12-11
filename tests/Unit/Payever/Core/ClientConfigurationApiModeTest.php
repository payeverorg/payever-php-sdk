<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Http\Response;
use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use PHPUnit\Framework\TestCase;

/**
 * The API mode ignores case and whitespace. Any other value throws ConfigurationException.
 *
 * @see \Payever\Sdk\Core\ClientConfiguration::setApiMode()
 */
class ClientConfigurationApiModeTest extends TestCase
{
    /** @var ClientConfiguration */
    private $configuration;

    protected function setUp(): void
    {
        $this->configuration = new ClientConfiguration('client-id', 'client-secret', 'business-uuid');
    }

    public function testDefaultIsLive()
    {
        $this->assertSame(ClientConfiguration::API_MODE_LIVE, $this->configuration->getApiMode());
    }

    /**
     * @dataProvider validModeDataProvider
     *
     * @param string $mode
     * @param string $expected
     */
    public function testValidModesAreNormalized($mode, $expected)
    {
        $this->configuration->setApiMode($mode);

        $this->assertSame($expected, $this->configuration->getApiMode());
    }

    /**
     * @return array
     */
    public static function validModeDataProvider()
    {
        return array(
            'live' => array('live', 'live'),
            'sandbox' => array('sandbox', 'sandbox'),
            'capitalized' => array('Sandbox', 'sandbox'),
            'upper case with spaces' => array(' SANDBOX ', 'sandbox'),
            'live upper case' => array('LIVE', 'live'),
        );
    }

    /**
     * @dataProvider invalidModeDataProvider
     *
     * @param string $mode
     */
    public function testInvalidModeThrowsAndKeepsCurrentMode($mode)
    {
        $this->configuration->setApiMode(ClientConfiguration::API_MODE_SANDBOX);

        try {
            $this->configuration->setApiMode($mode);
            $this->fail('ConfigurationException expected');
        } catch (ConfigurationException $exception) {
            $this->assertSame(sprintf('API mode `%s` is not valid', $mode), $exception->getMessage());
        }

        $this->assertSame(ClientConfiguration::API_MODE_SANDBOX, $this->configuration->getApiMode());
    }

    /**
     * @return array
     */
    public static function invalidModeDataProvider()
    {
        return array(
            'empty' => array(''),
            'test' => array('test'),
            'number' => array('1'),
        );
    }

    public function testCapitalizedSandboxUsesSandboxUrl()
    {
        $this->configuration
            ->setApiMode('Sandbox')
            ->setCustomSandboxUrl('https://sandbox.example.test/')
            ->setCustomLiveUrl('https://live.example.test/');

        $connection = new RecordingConnection($this->configuration);
        $connection->executeQueue[] = new Response();
        $client = new CommonApiClient($connection);

        $client->getCurrenciesRequest();

        $this->assertStringStartsWith('https://sandbox.example.test/', $connection->executed[0]->getUrl());
    }
}
