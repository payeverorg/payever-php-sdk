<?php

/**
 * List payment subscriptions of the business.
 *
 * The filter is optional and sent as query parameters, only the fields that are set are sent:
 * - limit: subscriptions per page;
 * - page: page number, starts at 1.
 * The status and created date filters from the documentation are not supported by the API yet.
 * See https://docs.payever.org/api/payments/v3/subscriptions
 */

use Payever\Sdk\Payments\Http\RequestEntity\ListSubscriptionsRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\SubscriptionsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $subscriptionsApiClient = new SubscriptionsApiClient($connection);

    /* Second page of 20 subscriptions. */
    $filter = new ListSubscriptionsRequest();
    $filter->setLimit(20)->setPage(2);

    /* Send list request. Call it without the filter to get all subscriptions. */
    $listResponse = $subscriptionsApiClient->listSubscriptionsRequest($filter);

    /** @var ListSubscriptionsResponse $listResponseEntity */
    $listResponseEntity = $listResponse->getResponseEntity();

    ResultPrinter::printText('Total: ' . $listResponseEntity->getTotal());
    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($listResponseEntity->getResult());
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
