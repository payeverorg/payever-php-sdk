<?php

/**
 * Provide rate calculations.
 * See https://docs.payever.org/api/payments/v3/payment-options/list-payment-rates
 */

use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentRatesResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $variantId = 'payment-method-variant-id';
    $amount = 1000;
    $downpayment = 100;

    /* Get the all payment rates. */
    $paymentRatesResponse = $paymentsApiClient->listPaymentRatesRequest($variantId, $amount, $downpayment);

    /** @var ListPaymentRatesResponse $paymentRatesResponseEntity */
    $paymentRatesResponseEntity = $paymentRatesResponse->getResponseEntity();

    echo json_encode($paymentRatesResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
