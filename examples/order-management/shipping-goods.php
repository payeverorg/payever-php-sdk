<?php

/**
 * Ship goods: capture a payment, here 500 including a delivery fee of 100.
 * See https://docs.payever.org/api/payments/v3/capture-payments/shipping-goods
 */

use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentId = '--PAYMENT-ID--';

    $shippingGoodsPaymentRequest = new ShippingGoodsPaymentRequest();
    $shippingGoodsPaymentRequest->setAmount(500)
        ->setDeliveryFee(100);

    /* Send shipping goods request. Without an amount the full amount is captured. */
    $shippingGoodsResponse = $paymentsApiClient->shippingGoodsPaymentRequest(
        $paymentId,
        $shippingGoodsPaymentRequest
    );

    /** @var PaymentResponse $shippingGoodsResponseEntity */
    $shippingGoodsResponseEntity = $shippingGoodsResponse->getResponseEntity();

    echo json_encode($shippingGoodsResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
