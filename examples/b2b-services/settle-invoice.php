<?php

/**
 * Inform the insurance provider that the business customer has fully settled the amount.
 * See https://docs.payever.org/api/payments/v3/b2b-services/settle-invoice
 */

use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $b2bApiClient = new B2BApiClient($connection);

    $paymentId = '--PAYMENT-ID--';

    /* Send settle request. */
    $settleResponse = $b2bApiClient->settlePaymentRequest($paymentId);

    /** @var PaymentResponse $settleResponseEntity */
    $settleResponseEntity = $settleResponse->getResponseEntity();

    echo json_encode($settleResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
