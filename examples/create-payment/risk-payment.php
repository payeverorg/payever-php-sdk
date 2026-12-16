<?php

/**
 * Retrieve Session Risk ID
 */

use Payever\Sdk\Payments\Enum\PaymentMethod;
use Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $paymentMethod = PaymentMethod::METHOD_OPENBANK_PAY_SLICE_THREE;

    /* Send risk payment request. */
    $riskPaymentResponse = $paymentsApiClient->riskPaymentRequest($paymentMethod);

    /** @var RiskPaymentResponse $riskPaymentResponseEntity */
    $riskPaymentResponseEntity = $riskPaymentResponse->getResponseEntity();

    echo 'Risk org id: ' . $riskPaymentResponseEntity->getResult()->getRiskOrgId() . PHP_EOL;
    echo 'Risk session id: ' . $riskPaymentResponseEntity->getResult()->getRiskSessionId() . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
