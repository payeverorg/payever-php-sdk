<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Base;

use Payever\Sdk\Core\Base\ApiClientInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Http\RequestEntity\ListSubscriptionsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ReactivateSubscriptionRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;

/**
 * Interface represents payever Subscriptions API Connector
 */
interface SubscriptionsApiClientInterface extends ApiClientInterface
{
    /**
     * Sends a request to retrieve the list of subscriptions.
     *
     * @param ListSubscriptionsRequest|null $filter Pagination options (limit and page).
     *
     * @return ResponseInterface
     *
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listSubscriptionsRequest(?ListSubscriptionsRequest $filter = null): ResponseInterface;

    /**
     * Sends a request to retrieve a subscription.
     *
     * @param string $subscriptionId
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $subscriptionId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrieveSubscriptionRequest(string $subscriptionId): ResponseInterface;

    /**
     * Sends a request to update a subscription.
     *
     * @param string                    $subscriptionId
     * @param UpdateSubscriptionRequest $subscription     The fields to update.
     * @param string|null               $uniqueIdentifier The idempotency key.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $subscriptionId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function updateSubscriptionRequest(
        string $subscriptionId,
        UpdateSubscriptionRequest $subscription,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to cancel a subscription.
     *
     * @param string      $subscriptionId
     * @param string|null $uniqueIdentifier The idempotency key.
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $subscriptionId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function cancelSubscriptionRequest(
        string $subscriptionId,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to reactivate a subscription.
     *
     * @param string                             $subscriptionId
     * @param ReactivateSubscriptionRequest|null $reactivate       The optional next charge date.
     * @param string|null                        $uniqueIdentifier The idempotency key.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $subscriptionId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function reactivateSubscriptionRequest(
        string $subscriptionId,
        ?ReactivateSubscriptionRequest $reactivate = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to retrieve the history of a subscription.
     *
     * @param string $subscriptionId
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $subscriptionId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function historySubscriptionRequest(string $subscriptionId): ResponseInterface;
}
