<?php

/**
 * Provides a list of currencies supported by payever, keyed by currency code.
 * This endpoint is public and does not require an access token.
 */

use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $commonApiClient = new CommonApiClient($connection);

    /* Get the currencies with names in English. */
    $currenciesResponse = $commonApiClient->getCurrenciesRequest('en');

    /** @var GetCurrenciesResponse $currenciesResponseEntity */
    $currenciesResponseEntity = $currenciesResponse->getResponseEntity();

    echo json_encode($currenciesResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
