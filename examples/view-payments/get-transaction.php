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

    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($paymentDetailsResponseEntity->getResult());
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
