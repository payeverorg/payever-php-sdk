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
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Base\PaymentsApiClientInterface;
use Payever\Sdk\Payments\Enum\BusinessType;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CancelItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CancelPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CreatePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsWithVariantsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentRatesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentSettingsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrievePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubmitPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\TermsPaymentResponse;

/**
 * This class represents payever Payments API Connector
 * The PaymentsApiClient class handles payever Payments API interactions, including payment creation and management.
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
class PaymentsApiClient extends ApiClient implements PaymentsApiClientInterface
{
    public const SUB_URL_CREATE_PAYMENT = 'api/v3/payment';
    public const SUB_URL_CREATE_PAYMENT_SUBMIT = 'api/v3/payment/submit';
    public const SUB_URL_RISK_PAYMENT = 'api/v2/payment/risk/{paymentMethod}';
    public const SUB_URL_TERMS_PAYMENT = 'api/payment/terms/{variantId}';
    public const SUB_URL_RETRIEVE_PAYMENT = 'api/payment/{paymentId}';
    public const SUB_URL_LIST_PAYMENTS = 'api/payment';
    public const SUB_URL_REFUND_PAYMENT = 'api/payment/refund/{paymentId}';
    public const SUB_URL_AUTHORIZE_PAYMENT = 'api/payment/authorize/{paymentId}';
    public const SUB_URL_REMIND_PAYMENT = 'api/payment/remind/{paymentId}';
    public const SUB_URL_COLLECT_PAYMENTS = 'api/payment/collect/{paymentId}';
    public const SUB_URL_LATE_PAYMENTS = 'api/payment/late-payment/{paymentId}';
    public const SUB_URL_SHIPPING_GOODS_PAYMENT = 'api/payment/shipping-goods/{paymentId}';
    public const SUB_URL_CANCEL_PAYMENT = 'api/payment/cancel/{paymentId}';
    public const SUB_URL_EDIT_PAYMENT = 'api/payment/edit/{paymentId}';
    public const SUB_URL_RETRIEVE_API_CALL = 'api/{callId}';
    public const SUB_URL_LIST_PAYMENT_OPTIONS = 'api/shop/{businessUuid}/payment-options/{channel}';
    public const SUB_URL_LIST_PAYMENT_OPTIONS_VARIANTS = 'api/shop/{businessUuid}/payment-options/variants/{channel}';
    public const SUB_URL_LIST_PAYMENT_RATES = 'api/payment/{variantId}/rates';
    public const SUB_URL_SETTINGS = 'api/shop/{businessUuid}/settings/{channel}';
    public const SUB_URL_TRANSACTION = 'api/rest/v1/transactions/{paymentId}';

    /**
     * {@inheritdoc}
     */
    public function createPaymentRequest(CreatePaymentRequest $createPaymentRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CREATE_PAYMENT))
            ->setContentTypeJson()
            ->setRequestEntity($createPaymentRequest)
            ->setResponseEntity(new CreatePaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function submitPaymentRequest(SubmitPaymentRequest $submitPaymentRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CREATE_PAYMENT_SUBMIT))
            ->setContentTypeJson()
            ->setRequestEntity($submitPaymentRequest)
            ->setResponseEntity(new SubmitPaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function riskPaymentRequest(string $paymentMethod): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_RISK_PAYMENT, $paymentMethod))
            ->setResponseEntity(new RiskPaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function termsPaymentRequest(
        string $variantId,
        ?TermsPaymentRequest $paymentRequest = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_TERMS_PAYMENT, $variantId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest ?? new TermsPaymentRequest())
            ->setResponseEntity(new TermsPaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function retrievePaymentRequest(string $paymentId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_RETRIEVE_PAYMENT, $paymentId))
            ->setResponseEntity(new RetrievePaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function listPaymentsRequest(?ListPaymentsRequest $listPaymentsRequest = null): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_LIST_PAYMENTS))
            ->setRequestEntity($listPaymentsRequest ?? new ListPaymentsRequest())
            ->setResponseEntity(new ListPaymentsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function refundPaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $refundPaymentRequest = new RefundPaymentRequest(['amount' => $amount]);

        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_REFUND_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($refundPaymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function refundItemsPaymentRequest(
        string $paymentId,
        array $items,
        ?float $deliveryFee = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $refundPaymentRequest = new RefundItemsPaymentRequest();
        $refundPaymentRequest->setPaymentItems($items);

        if ($deliveryFee) {
            $refundPaymentRequest->setDeliveryFee($deliveryFee);
        }

        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_REFUND_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($refundPaymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function editPaymentRequest(
        string $paymentId,
        EditPaymentRequest $editPaymentRequest,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_EDIT_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($editPaymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function authorizePaymentRequest(
        string $paymentId,
        ?AuthorizePaymentRequest $paymentRequest = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_AUTHORIZE_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest ?? new AuthorizePaymentRequest())
            ->setResponseEntity(new PaymentCallResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function remindPaymentRequest(string $paymentId): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_REMIND_PAYMENT, $paymentId))
            ->setResponseEntity(new PaymentCallResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function collectPaymentsRequest(string $paymentId): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_COLLECT_PAYMENTS, $paymentId))
            ->setResponseEntity(new PaymentCallResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function latePaymentsRequest(string $paymentId): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_LATE_PAYMENTS, $paymentId))
            ->setResponseEntity(new PaymentCallResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function shippingGoodsPaymentRequest(
        string $paymentId,
        ?ShippingGoodsPaymentRequest $paymentRequest = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_SHIPPING_GOODS_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest ?? new ShippingGoodsPaymentRequest())
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function cancelPaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $cancelRequest = new CancelPaymentRequest(['amount' => $amount]);

        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CANCEL_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($cancelRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function cancelItemsPaymentRequest(
        string $paymentId,
        array $items,
        ?float $deliveryFee = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $cancelPaymentRequest = new CancelItemsPaymentRequest();
        $cancelPaymentRequest->setPaymentItems($items);

        if ($deliveryFee) {
            $cancelPaymentRequest->setDeliveryFee($deliveryFee);
        }

        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CANCEL_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($cancelPaymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function retrieveApiCallRequest(string $callId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_RETRIEVE_API_CALL, $callId))
            ->setResponseEntity(new RetrieveApiCallResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function listPaymentOptionsRequest(
        array $params = [],
        string $businessUuid = '',
        string $channel = ''
    ): ResponseInterface {
        $businessUuid = $this->resolveBusinessUuid($businessUuid);
        $channel = $channel ?: $this->getConfiguration()->getChannelSet();

        $request = RequestBuilder::get()
            ->setUrl(
                $this->url(self::SUB_URL_LIST_PAYMENT_OPTIONS, $businessUuid, $channel) . $this->queryString($params)
            )
            ->setResponseEntity(new ListPaymentOptionsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function listPaymentOptionsWithVariantsRequest(
        array $params = [],
        string $businessUuid = '',
        string $channel = ''
    ): ResponseInterface {
        $businessUuid = $this->resolveBusinessUuid($businessUuid);
        $channel = $channel ?: $this->getConfiguration()->getChannelSet();

        $request = RequestBuilder::get()
            ->setUrl(
                $this->url(self::SUB_URL_LIST_PAYMENT_OPTIONS_VARIANTS, $businessUuid, $channel)
                . $this->queryString($params)
            )
            ->setResponseEntity(new ListPaymentOptionsWithVariantsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function listPaymentRatesRequest(
        string $variantId,
        float $amount,
        ?float $downpayment = null
    ): ResponseInterface {
        $query = array_filter(['amount' => $amount, 'downpayment' => $downpayment]);

        $request = RequestBuilder::get()
            ->setUrl(
                $this->url(self::SUB_URL_LIST_PAYMENT_RATES, $variantId) . $this->queryString($query)
            )
            ->setResponseEntity(new ListPaymentRatesResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function paymentSettingsRequest(string $businessUuid = '', string $channel = ''): ResponseInterface
    {
        $businessUuid = $this->resolveBusinessUuid($businessUuid);
        $channel = $channel ?: $this->getConfiguration()->getChannelSet();

        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_SETTINGS, $businessUuid, $channel))
            ->setResponseEntity(new PaymentSettingsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function isB2bSearchActive(string $businessUuid = '', string $channel = ''): bool
    {
        $b2bTypes = [BusinessType::B2B, BusinessType::MIXED];
        /** @var PaymentSettingsResponse $response */
        $response = $this->paymentSettingsRequest($businessUuid, $channel)->getResponseEntity();

        return in_array($response->getType(), $b2bTypes, true) && $response->getB2bSearch();
    }

    /**
     * {@inheritdoc}
     */
    public function getTransactionRequest(string $paymentId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_TRANSACTION, $paymentId))
            ->setResponseEntity(new GetTransactionResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * Returns the given business UUID, or the configured one if none is given.
     *
     * @param string $businessUuid
     *
     * @return string
     *
     * @throws ConfigurationException If no business UUID is given or configured.
     */
    protected function resolveBusinessUuid(string $businessUuid): string
    {
        $businessUuid = $businessUuid ?: (string) $this->getConfiguration()->getBusinessUuid();

        if ($businessUuid === '') {
            throw new ConfigurationException(
                'Business UUID is not set: pass it as an argument or set business_uuid in the client configuration.'
            );
        }

        return $businessUuid;
    }

    /**
     * Returns "?" followed by the query string, or an empty string if there are no parameters.
     *
     * @param array $query
     *
     * @return string
     */
    private function queryString(array $query): string
    {
        return empty($query) ? '' : '?' . http_build_query($query);
    }
}
