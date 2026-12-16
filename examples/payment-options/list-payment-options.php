<?php

/**
 * Provides a list of available payment options in your payever account.
 * See https://docs.payever.org/api/payments/v3/payment-options/list-payment-options
 */

use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    /* Get the all payment options. */
    $paymentOptionsResponse = $paymentsApiClient->listPaymentOptionsRequest();

    /** @var ListPaymentOptionsResponse $paymentOptionsResponseEntity */
    $paymentOptionsResponseEntity = $paymentOptionsResponse->getResponseEntity();

    echo json_encode($paymentOptionsResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
