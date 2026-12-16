<?php

/**
 * Fetch a transaction with its history and actions, from api/rest/v1/transactions.
 */

use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentId = '--PAYMENT-ID--';

    /* Retrieve the transaction. */
    $paymentDetailsResponse = $paymentsApiClient->getTransactionRequest($paymentId);

    /** @var GetTransactionResponse $paymentDetailsResponseEntity */
    $paymentDetailsResponseEntity = $paymentDetailsResponse->getResponseEntity();

    echo json_encode($paymentDetailsResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
