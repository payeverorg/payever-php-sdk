<?php

/**
 * Capture a transaction partially.
 * See https://docs.payever.org/api/payments/v3/capture-payments/partial-capture
 */

use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentId = '--PAYMENT-ID--';
    $amount = 100;

    $shippingGoodsRequest = new ShippingGoodsPaymentRequest();
    $shippingGoodsRequest->setAmount($amount);

    /* Send partial shipping goods request. */
    $shippingGoodsResponse = $paymentsApiClient->shippingGoodsPaymentRequest($paymentId, $shippingGoodsRequest);

    /** @var PaymentResponse $shippingGoodsResponseEntity */
    $shippingGoodsResponseEntity = $shippingGoodsResponse->getResponseEntity();

    echo json_encode($shippingGoodsResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
