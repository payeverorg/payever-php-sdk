<?php

/**
 * Send verify request to inform payever that the merchant has verified.
 * See https://docs.payever.org/api/payments/v3/pos-services/verify
 */

use Payever\Sdk\Payments\Http\MessageEntity\Payment\SellerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\VerifyEntity;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\POSApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $posApiClients = new POSApiClient($connection);

    $paymentId = 'some-pos-payment-id';

    $sellerEntity = new SellerEntity();
    $sellerEntity->setId('some-seller-id');
    $sellerEntity->setEmail('email@email.com');
    $sellerEntity->setFirstName('Test');
    $sellerEntity->setLastName('Test');

    $verifyEntity = new VerifyEntity();
    $verifyEntity->setType('id');
    $verifyEntity->setTwoFactor('sms');

    $verifyPaymentRequest = new VerifyPaymentRequest();
    $verifyPaymentRequest->setCode(12345);
    $verifyPaymentRequest->setVerified(false);
    $verifyPaymentRequest->setSeller($sellerEntity);
    $verifyPaymentRequest->setVerify($verifyEntity);

    /* Send verify request. */
    $verifyResponse = $posApiClients->verifyPaymentRequest($paymentId, $verifyPaymentRequest);

    /** @var PaymentResponse $verifyResponseEntity */
    $verifyResponseEntity = $verifyResponse->getResponseEntity();

    echo json_encode($verifyResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
