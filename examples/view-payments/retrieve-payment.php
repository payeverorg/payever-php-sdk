<?php

/**
 * Fetch details about a specific transaction.
 * See https://docs.payever.org/api/payments/v3/view-payments/retrieve-payment
 */

use Payever\Sdk\Payments\Http\ResponseEntity\RetrievePaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentId = '--PAYMENT-ID--';

    /* Retrieve the payment details. */
    $paymentDetailsResponse = $paymentsApiClient->retrievePaymentRequest($paymentId);

    /** @var RetrievePaymentResponse $paymentDetailsResponseEntity */
    $paymentDetailsResponseEntity = $paymentDetailsResponse->getResponseEntity();

    echo json_encode($paymentDetailsResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
