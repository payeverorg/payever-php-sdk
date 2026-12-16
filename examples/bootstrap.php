<?php

// Use your project's autoloader here. It must also provide psr/log, which the SDK does not install:
// composer require psr/log
require_once __DIR__ . '/../vendor/autoload.php';

/**
* Initialize the payever API library with your API keys.
* See: https://docs.payever.org/api/payments/v3/getting-started-v3/authentication
*/

$clientId = 'your-client-id';
$clientSecret = 'your-client-secret';
$businessUuid = 'your-business-uuid';

$clientConfiguration = new \Payever\Sdk\Core\ClientConfiguration();
$clientConfiguration
    ->setChannelSet(\Payever\Sdk\Core\Enum\ChannelSet::CHANNEL_API)
    ->setApiMode(\Payever\Sdk\Core\ClientConfiguration::API_MODE_SANDBOX)
    ->setClientId($clientId)
    ->setClientSecret($clientSecret)
    ->setBusinessUuid($businessUuid);

/**
 * One connection for all API clients: it authorizes, sends and logs the requests.
 * Optional arguments: a token storage, a PSR-3 logger and an HTTP sender (CurlClient by default).
 */
$connection = new \Payever\Sdk\Core\Connection($clientConfiguration);
