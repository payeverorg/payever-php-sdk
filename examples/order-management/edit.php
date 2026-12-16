<?php

/**
 * Adjust the amount of a transaction.
 * See https://docs.payever.org/api/payments/v3/order-management/edit
 */

use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentId = '--PAYMENT-ID--';
    $editRequest = new EditPaymentRequest();
    $editRequest
        ->setAmount(600)
        ->setReferenceExtra('--REFERENCE-EXTRA--')
        ->setReferenceCustomer('--REFERENCE-CUSTOMER--');

    /* Send edit request. */
    $editResponse = $paymentsApiClient->editPaymentRequest($paymentId, $editRequest);

    /** @var PaymentResponse $editResponseEntity */
    $editResponseEntity = $editResponse->getResponseEntity();

    echo json_encode($editResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
