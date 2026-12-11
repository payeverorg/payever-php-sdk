<?php

/**
 * Get the history of a payment subscription.
 * See https://docs.payever.org/api/payments/v3/subscriptions
 */

use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use Payever\Sdk\Payments\SubscriptionsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $subscriptionsApiClient = new SubscriptionsApiClient($connection);

    $subscriptionId = '--SUBSCRIPTION-ID--';

    /* Send history request. */
    $historyResponse = $subscriptionsApiClient->historySubscriptionRequest($subscriptionId);

    /** @var SubscriptionHistoryResponse $historyResponseEntity */
    $historyResponseEntity = $historyResponse->getResponseEntity();

    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($historyResponseEntity->getResult());
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
