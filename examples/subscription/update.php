<?php

/**
 * Update a payment subscription.
 * Only the fields that are set are sent.
 *
 * Supported fields: collection and recurring (interval_unit, interval_count).
 * - recurring start_date is rejected by the API;
 * - recurring replaces the whole object, so send every recurring field you want to keep.
 * See https://docs.payever.org/api/payments/v3/subscriptions
 */

use Payever\Sdk\Payments\Enum\SubscriptionEnum;
use Payever\Sdk\Payments\Http\MessageEntity\SubscriptionRecurringEntity;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;
use Payever\Sdk\Payments\SubscriptionsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $subscriptionsApiClient = new SubscriptionsApiClient($connection);

    $subscriptionId = '--SUBSCRIPTION-ID--';

    /* Charge every 2 weeks. */
    $recurring = new SubscriptionRecurringEntity();
    $recurring
        ->setIntervalUnit(SubscriptionEnum::INTERVAL_UNIT_WEEK)
        ->setIntervalCount(2);

    $subscription = new UpdateSubscriptionRequest();
    $subscription
        ->setCollection(SubscriptionEnum::COLLECTION_AUTOMATIC)
        ->setRecurring($recurring);

    /* Send update request. */
    $updateResponse = $subscriptionsApiClient->updateSubscriptionRequest($subscriptionId, $subscription);

    /** @var SubscriptionResponse $updateResponseEntity */
    $updateResponseEntity = $updateResponse->getResponseEntity();

    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($updateResponseEntity->getResult());
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
