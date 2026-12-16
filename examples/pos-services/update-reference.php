<?php

/**
 * Send modify reference request of POS transaction.
 * See https://docs.payever.org/api/payments/v3/pos-services/update-reference
 */

use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\POSApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $posApiClients = new POSApiClient($connection);

    $paymentId = 'some-pos-payment-id';
    $reference = 'some-reference';

    /* Send update reference request. */
    $updateReferenceResponse = $posApiClients->updateReferenceRequest($paymentId, $reference);

    /** @var PaymentResponse $updateReferenceResponseEntity */
    $updateReferenceResponseEntity = $updateReferenceResponse->getResponseEntity();

    echo json_encode($updateReferenceResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
