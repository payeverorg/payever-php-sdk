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
use Payever\Sdk\Core\Exception\ConfigurationException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\TermsPaymentRequest;

/**
 * Interface represents payever Payments API Connector
 */
interface PaymentsApiClientInterface extends ApiClientInterface
{
    /**
     * Sends a request to create payment
     *
     * @link https://docs.payever.org/api/payments/v3/create-payment/create-payments Documentation
     *
     * @param CreatePaymentRequest $createPaymentRequest
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function createPaymentRequest(CreatePaymentRequest $createPaymentRequest): ResponseInterface;

    /**
     * Sends a request to submit payment
     *
     * @link https://docs.payever.org/api/payments/v3/create-payment/submit-payments Documentation
     *
     * @param SubmitPaymentRequest $submitPaymentRequest
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function submitPaymentRequest(SubmitPaymentRequest $submitPaymentRequest): ResponseInterface;

    /**
     * Requests payment risks
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $paymentMethod
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentMethod is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function riskPaymentRequest(string $paymentMethod): ResponseInterface;

    /**
     * Requests payment terms
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string                   $variantId
     * @param TermsPaymentRequest|null $paymentRequest If null, an empty request is sent.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $variantId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function termsPaymentRequest(
        string $variantId,
        ?TermsPaymentRequest $paymentRequest = null
    ): ResponseInterface;

    /**
     * Requests payment details
     *
     * @link https://docs.payever.org/api/payments/v3/view-payments/retrieve-payment Documentation
     *
     * @param string $paymentId Payment ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrievePaymentRequest(string $paymentId): ResponseInterface;

    /**
     * Requests payments details
     *
     * @link https://docs.payever.org/api/payments/v3/view-payments/list-payments Documentation
     *
     * @param ListPaymentsRequest|null $listPaymentsRequest If null, payments are listed without filters.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listPaymentsRequest(?ListPaymentsRequest $listPaymentsRequest = null): ResponseInterface;

    /**
     * Sends a request to refund payment
     *
     * @link https://docs.payever.org/api/payments/v3/order-management/refund Documentation
     *
     * @param string      $paymentId Payment ID
     * @param float|null  $amount Specify the refund amount. If no amount is set, the whole amount will be refunded.
     * @param string|null $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function refundPaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to refund payment items
     *
     * @link https://docs.payever.org/api/payments/v3/order-management/partial-refund Documentation
     *
     * @param string              $paymentId Payment ID
     * @param PaymentItemEntity[] $items Specify the refund items.
     * @param float|null          $deliveryFee Shipping total.
     * @param string|null         $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function refundItemsPaymentRequest(
        string $paymentId,
        array $items,
        ?float $deliveryFee = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to edit payment
     *
     * @link https://docs.payever.org/api/payments/v3/order-management/edit Documentation
     *
     * @param string             $paymentId Payment ID
     * @param EditPaymentRequest $editPaymentRequest Specify the edit payment request.
     * @param string|null        $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function editPaymentRequest(
        string $paymentId,
        EditPaymentRequest $editPaymentRequest,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to authorize previously made payment
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string                       $paymentId Payment ID
     * @param AuthorizePaymentRequest|null $paymentRequest If null, an empty request is sent.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function authorizePaymentRequest(
        string $paymentId,
        ?AuthorizePaymentRequest $paymentRequest = null
    ): ResponseInterface;

    /**
     * Requests to remind customer to pay the bill. Santander DE Invoice only.
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $paymentId Payment ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function remindPaymentRequest(string $paymentId): ResponseInterface;

    /**
     * Requests to collect payment. Santander DE Invoice only.
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $paymentId Payment ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function collectPaymentsRequest(string $paymentId): ResponseInterface;

    /**
     * Requests to notify late payment. Santander DE Invoice only.
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $paymentId Payment ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function latePaymentsRequest(string $paymentId): ResponseInterface;

    /**
     * Sends a request about completing shipping
     *
     * @link https://docs.payever.org/api/payments/v3/capture-payments/shipping-goods Documentation
     *
     * @param string                           $paymentId Payment ID
     * @param ShippingGoodsPaymentRequest|null $paymentRequest If null, the whole payment is shipped.
     * @param string|null                      $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function shippingGoodsPaymentRequest(
        string $paymentId,
        ?ShippingGoodsPaymentRequest $paymentRequest = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to cancel non-completed payment
     *
     * @link https://docs.payever.org/api/payments/v3/order-management/cancel Documentation
     *
     * @param string      $paymentId Payment ID
     * @param float|null  $amount The amount to cancel. If null, the whole amount is cancelled.
     * @param string|null $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function cancelPaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to cancel payment items
     *
     * @link https://docs.payever.org/api/payments/v3/order-management/partial-cancel Documentation
     *
     * @param string              $paymentId Payment ID
     * @param PaymentItemEntity[] $items Specify the cancel items.
     * @param null|float          $deliveryFee Shipping total.
     * @param string|null         $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function cancelItemsPaymentRequest(
        string $paymentId,
        array $items,
        ?float $deliveryFee = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Requests serialized API Call record
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $callId API Call ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $callId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrieveApiCallRequest(string $callId): ResponseInterface;

    /**
     * Returns payment options
     *
     * @link https://docs.payever.org/api/payments/v2/payment-options/list-variant-options
     *
     * @param array  $params Query parameters: _locale, _currency
     * @param string $businessUuid Business UUID
     * @param string $channel Shopsystem channel
     *
     * @return ResponseInterface
     *
     * @throws ConfigurationException If no business UUID is given or configured.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listPaymentOptionsRequest(
        array $params = [],
        string $businessUuid = '',
        string $channel = ''
    ): ResponseInterface;

    /**
     * Same as listPaymentOptionsRequest, additionally contains list of payment option variants
     *
     * @link https://docs.payever.org/api/payments/v2/payment-options/list-variant-options
     *
     * @param array  $params Query parameters: _locale, _currency
     * @param string $businessUuid Business UUID
     * @param string $channel Shopsystem channel
     *
     * @return ResponseInterface
     *
     * @throws ConfigurationException If no business UUID is given or configured.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listPaymentOptionsWithVariantsRequest(
        array $params = [],
        string $businessUuid = '',
        string $channel = ''
    ): ResponseInterface;

    /**
     * Provide payment rates calculations
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string     $variantId Payment Option Variant Id
     * @param float      $amount Payment Amount
     * @param float|null $downpayment Payment Downpayment
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $variantId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listPaymentRatesRequest(
        string $variantId,
        float $amount,
        ?float $downpayment = null
    ): ResponseInterface;

    /**
     * Returns account settings
     *
     * @param string $businessUuid Business UUID
     * @param string $channel Shopsystem channel
     *
     * @return ResponseInterface
     *
     * @throws ConfigurationException If no business UUID is given or configured.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function paymentSettingsRequest(string $businessUuid = '', string $channel = ''): ResponseInterface;

    /**
     * Returns whether the business is B2B or mixed and has B2B company search enabled.
     *
     * @param string $businessUuid Business UUID
     * @param string $channel Shopsystem channel
     *
     * @return bool
     *
     * @throws ConfigurationException If no business UUID is given or configured.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function isB2bSearchActive(string $businessUuid = '', string $channel = ''): bool;

    /**
     * Returns transaction
     *
     * @param string $paymentId Payment ID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function getTransactionRequest(string $paymentId): ResponseInterface;
}
