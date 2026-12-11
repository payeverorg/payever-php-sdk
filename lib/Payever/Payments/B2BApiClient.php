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
use Payever\Sdk\Payments\Base\B2BApiClientInterface;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimUploadPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;
use Payever\Sdk\Payments\Http\RequestEntity\InvoicePaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanyCreditResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;

/**
 * This class represents payever B2B Payments API Connector
 * The B2BApiClient class interacts with the payever API to perform B2B payment actions
 * This endpoint is available for Allianz Trade pay and BFS B2B BNPL
 */
class B2BApiClient extends ApiClient implements B2BApiClientInterface
{
    public const SUB_URL_COMPANY_SEARCH = 'api/b2b/search';
    public const SUB_URL_COMPANY_SEARCH_CREDIT = 'api/b2b/search/credit';
    public const SUB_URL_SETTLE_PAYMENT = 'api/payment/settle/{paymentId}';
    public const SUB_URL_INVOICE_PAYMENT = 'api/payment/invoice/{paymentId}';
    public const SUB_URL_CLAIM_PAYMENT = 'api/payment/claim/{paymentId}';
    public const SUB_URL_CLAIM_UPLOAD_PAYMENT = 'api/payment/claim-upload/{paymentId}';

    /**
     * {@inheritdoc}
     */
    public function companySearchRequest(CompanySearchRequest $companySearchRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_COMPANY_SEARCH))
            ->setContentTypeJson()
            ->setRequestEntity($companySearchRequest)
            ->setResponseEntity(new CompanySearchResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function companyCreditRequest(CompanyCreditRequest $companyCreditRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_COMPANY_SEARCH_CREDIT))
            ->setContentTypeJson()
            ->setRequestEntity($companyCreditRequest)
            ->setResponseEntity(new CompanyCreditResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_CREATE_PAYMENT);
    }

    /**
     * {@inheritdoc}
     */
    public function settlePaymentRequest(string $paymentId, ?string $uniqueIdentifier = null): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_SETTLE_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function invoicePaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_INVOICE_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity(new InvoicePaymentRequest(['amount' => $amount]))
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function claimPaymentRequest(string $paymentId, ClaimPaymentRequest $paymentRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CLAIM_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function claimUploadPaymentRequest(
        string $paymentId,
        ClaimUploadPaymentRequest $paymentRequest
    ): ResponseInterface {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_CLAIM_UPLOAD_PAYMENT, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }
}
