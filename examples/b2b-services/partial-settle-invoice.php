<?php

/**
 * Inform the insurance provider about partial payments made by customers.
 * See https://docs.payever.org/api/payments/v3/b2b-services/partial-settle-invoice
 */

use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $b2bApiClient = new B2BApiClient($connection);

    $paymentId = '--PAYMENT-ID--';
    $amount = 100;

    /* Send invoice request. */
    $invoiceResponse = $b2bApiClient->invoicePaymentRequest($paymentId, $amount);

    /** @var PaymentResponse $invoiceResponseEntity */
    $invoiceResponseEntity = $invoiceResponse->getResponseEntity();

    echo json_encode($invoiceResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
