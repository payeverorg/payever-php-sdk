<?php

/**
 * Provides information about the credit limits for a specific company.
 * See https://docs.payever.org/api/payments/v3/b2b-services/check-credit-line
 */

use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\CreditCompanyEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanyCreditResponse;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $b2bApiClient = new B2BApiClient($connection);

    $externalId = 'external-id';

    $company = new CreditCompanyEntity();
    $company->setExternalId($externalId);

    $companyCreditRequest = new CompanyCreditRequest();
    $companyCreditRequest->setCompany($company);

    /* Send company credit line request. */
    $companyCreditResponse = $b2bApiClient->companyCreditRequest($companyCreditRequest);

    /** @var CompanyCreditResponse $companyCreditResponseEntity */
    $companyCreditResponseEntity = $companyCreditResponse->getResponseEntity();

    echo json_encode($companyCreditResponseEntity->toArray(), JSON_PRETTY_PRINT) . PHP_EOL;
} catch (\Exception $e) {
    echo 'API call failed: ' . $e->getMessage() . PHP_EOL;
}
