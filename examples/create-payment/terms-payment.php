<?php

/**
 * Retrieve the terms of a payment method: legal text and form.
 */

use Payever\Sdk\Payments\Http\MessageEntity\Payment\ChannelEntity;
use Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\TermsPaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentMethodId = 'payment-method-variant-id';

    $channelEntity = new ChannelEntity();
    $channelEntity->setName('pos');
    $channelEntity->setType('self_checkout');

    $termsPaymentRequest = new TermsPaymentRequest();
    $termsPaymentRequest->setChannel($channelEntity);

    /* Send terms payment request. */
    $termsPaymentResponse = $paymentsApiClient->termsPaymentRequest($paymentMethodId, $termsPaymentRequest);

    /** @var TermsPaymentResponse $termsPaymentResponseEntity */
    $termsPaymentResponseEntity = $termsPaymentResponse->getResponseEntity();

    echo json_encode($termsPaymentResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
