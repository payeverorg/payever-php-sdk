<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Tests\Unit\Payever\Core\Fake\RecordingConnection;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Payments\PaymentsApiClient;
use PHPUnit\Framework\TestCase;

/**
 * Methods that fall back to the configured business UUID must throw ConfigurationException,
 * not TypeError, when no UUID is given or configured. No HTTP call is made.
 *
 * @see \Payever\Sdk\Payments\PaymentsApiClient::resolveBusinessUuid()
 */
class PaymentsApiClientBusinessUuidTest extends TestCase
{
    /** @var RecordingConnection */
    private $connection;

    /**
     * @param string|null $businessUuid
     *
     * @return PaymentsApiClient
     */
    private function createClient($businessUuid)
    {
        $configuration = new ClientConfiguration('client-id', 'client-secret', $businessUuid);
        $configuration
            ->setApiMode(ClientConfiguration::API_MODE_SANDBOX)
            ->setCustomSandboxUrl('http://127.0.0.1:1/');

        $this->connection = new RecordingConnection($configuration);
        $this->connection->executeQueue[] = new Response();

        return new PaymentsApiClient($this->connection);
    }

    /**
     * @dataProvider methodDataProvider
     *
     * @param string $method
     * @param array  $args
     */
    public function testMissingBusinessUuidThrowsConfigurationException($method, array $args)
    {
        $this->expectException(ConfigurationException::class);
        $this->expectExceptionMessage('Business UUID is not set');

        call_user_func_array(array($this->createClient(null), $method), $args);
    }

    /**
     * @return array
     */
    public static function methodDataProvider()
    {
        return array(
            'listPaymentOptionsRequest' => array('listPaymentOptionsRequest', array()),
            'listPaymentOptionsWithVariantsRequest' => array('listPaymentOptionsWithVariantsRequest', array()),
            'paymentSettingsRequest' => array('paymentSettingsRequest', array()),
            'isB2bSearchActive' => array('isB2bSearchActive', array()),
        );
    }

    /**
     * @return array
     */
    public static function urlDataProvider()
    {
        $endpoints = array(
            'payment options' => array('listPaymentOptionsRequest', 'api/shop/%s/payment-options/shopware'),
            'payment options with variants' => array(
                'listPaymentOptionsWithVariantsRequest',
                'api/shop/%s/payment-options/variants/shopware',
            ),
            'settings' => array('paymentSettingsRequest', 'api/shop/%s/settings/shopware'),
        );
        $sources = array(
            'argument over configured value' => array('configured-uuid', 'given-uuid', 'given-uuid'),
            'argument without configured value' => array(null, 'given-uuid', 'given-uuid'),
            'configured value for empty argument' => array('configured-uuid', '', 'configured-uuid'),
        );

        $cases = array();
        foreach ($endpoints as $endpointName => $endpoint) {
            foreach ($sources as $sourceName => $source) {
                $cases[$endpointName . ': ' . $sourceName] = array_merge($endpoint, $source);
            }
        }

        return $cases;
    }

    /**
     * @dataProvider urlDataProvider
     *
     * @param string      $method
     * @param string      $path       Expected path, with %s for the business UUID.
     * @param string|null $configured Business UUID in the configuration.
     * @param string      $argument   Business UUID passed to the endpoint.
     * @param string      $expected
     */
    public function testUrlUsesResolvedBusinessUuid($method, $path, $configured, $argument, $expected)
    {
        $method === 'paymentSettingsRequest'
            ? $this->createClient($configured)->{$method}($argument, 'shopware')
            : $this->createClient($configured)->{$method}(array(), $argument, 'shopware');

        $this->assertCount(1, $this->connection->executed);
        $this->assertSame('http://127.0.0.1:1/' . sprintf($path, $expected), $this->connection->executed[0]->getUrl());
    }

    public function testEmptyConfiguredValueThrowsConfigurationException()
    {
        $client = $this->createClient('');

        try {
            $client->paymentSettingsRequest('', 'shopware');
            $this->fail('ConfigurationException expected');
        } catch (ConfigurationException $exception) {
            $this->assertStringStartsWith('Business UUID is not set', $exception->getMessage());
        }
        $this->assertSame(array(), $this->connection->executed, 'nothing is sent');
    }
}
