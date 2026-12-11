<?php

/**
 * Download the contract PDF of a POS payment.
 */

use Payever\Sdk\Payments\Enum\PaymentMethod;
use Payever\Sdk\Payments\POSApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $posApiClients = new POSApiClient($connection);

    $paymentMethod = PaymentMethod::METHOD_SANTANDER_DE_INSTALLMENT;
    $paymentId = '--PAYMENT-ID--';
    $filePath = sys_get_temp_dir() . '/contract.pdf';

    /* Download the contract and save it to the file. */
    $posApiClients->downloadContractRequest($paymentMethod, $paymentId, $filePath);

    ResultPrinter::printText('Contract saved to ' . $filePath);
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
