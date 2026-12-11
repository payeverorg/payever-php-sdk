<?php

/**
 * Retrieve a payment subscription by id.
 * See https://docs.payever.org/api/payments/v3/subscriptions
 */

use Payever\Sdk\Payments\Http\ResponseEntity\Result\SubscriptionResult;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;
use Payever\Sdk\Payments\SubscriptionsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $subscriptionsApiClient = new SubscriptionsApiClient($connection);

    $subscriptionId = '--SUBSCRIPTION-ID--';

    /* Send retrieve request. */
    $retrieveResponse = $subscriptionsApiClient->retrieveSubscriptionRequest($subscriptionId);

    /** @var SubscriptionResponse $retrieveResponseEntity */
    $retrieveResponseEntity = $retrieveResponse->getResponseEntity();

    /** @var SubscriptionResult $subscription */
    $subscription = $retrieveResponseEntity->getResult();

    ResultPrinter::printText('Subscription status: ' . $subscription->getStatus());
    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($subscription);
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
