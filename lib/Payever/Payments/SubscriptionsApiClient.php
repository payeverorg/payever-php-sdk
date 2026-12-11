<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Payments
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Base\SubscriptionsApiClientInterface;
use Payever\Sdk\Payments\Http\RequestEntity\ListSubscriptionsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ReactivateSubscriptionRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateSubscriptionRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;

/**
 * Class represents payever Subscriptions API Connector
 */
class SubscriptionsApiClient extends ApiClient implements SubscriptionsApiClientInterface
{
    public const SUB_URL_LIST_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/list';
    public const SUB_URL_RETRIEVE_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/{subscriptionId}';
    public const SUB_URL_UPDATE_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/{subscriptionId}';
    public const SUB_URL_CANCEL_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/{subscriptionId}/cancel';
    public const SUB_URL_REACTIVATE_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/{subscriptionId}/reactivate';
    public const SUB_URL_HISTORY_PAYMENT_SUBSCRIPTION = 'api/v3/payment-subscription/{subscriptionId}/history';

    /**
     * {@inheritdoc}
     */
    public function listSubscriptionsRequest(?ListSubscriptionsRequest $filter = null): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->listSubscriptionsUrl($filter))
            ->setContentTypeJson()
            ->setResponseEntity(new ListSubscriptionsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function retrieveSubscriptionRequest(string $subscriptionId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_RETRIEVE_PAYMENT_SUBSCRIPTION, $subscriptionId))
            ->setContentTypeJson()
            ->setResponseEntity(new SubscriptionResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function updateSubscriptionRequest(
        string $subscriptionId,
        UpdateSubscriptionRequest $subscription,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_UPDATE_PAYMENT_SUBSCRIPTION, $subscriptionId))
            ->setContentTypeJson()
            ->setRequestEntity($subscription)
            ->setResponseEntity(new SubscriptionResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function cancelSubscriptionRequest(
        string $subscriptionId,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CANCEL_PAYMENT_SUBSCRIPTION, $subscriptionId))
            ->setContentTypeJson()
            ->setResponseEntity(new SubscriptionResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function reactivateSubscriptionRequest(
        string $subscriptionId,
        ?ReactivateSubscriptionRequest $reactivate = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_REACTIVATE_PAYMENT_SUBSCRIPTION, $subscriptionId))
            ->setContentTypeJson()
            ->setRequestEntity($reactivate ?: new ReactivateSubscriptionRequest())
            ->setResponseEntity(new SubscriptionResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function historySubscriptionRequest(string $subscriptionId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_HISTORY_PAYMENT_SUBSCRIPTION, $subscriptionId))
            ->setContentTypeJson()
            ->setResponseEntity(new SubscriptionHistoryResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * Returns the list subscriptions URL with the filter as the query string.
     *
     * @param ListSubscriptionsRequest|null $filter
     *
     * @return string
     */
    private function listSubscriptionsUrl(?ListSubscriptionsRequest $filter): string
    {
        $url = $this->url(self::SUB_URL_LIST_PAYMENT_SUBSCRIPTION);
        $query = $filter ? $filter->toQueryString() : '';

        return $query !== '' ? $url . '?' . $query : $url;
    }
}
