<?php

/**
 * Cancel a payment subscription. No further payments will be collected.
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

    /* Send cancel request. */
    $cancelResponse = $subscriptionsApiClient->cancelSubscriptionRequest($subscriptionId);

    /** @var SubscriptionResponse $cancelResponseEntity */
    $cancelResponseEntity = $cancelResponse->getResponseEntity();

    /** @var SubscriptionResult $subscription */
    $subscription = $cancelResponseEntity->getResult();

    ResultPrinter::printText('Subscription status: ' . $subscription->getStatus());
    ResultPrinter::printText('API call result:');
    ResultPrinter::printResultEntity($subscription);
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
