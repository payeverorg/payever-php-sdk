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
use Payever\Sdk\Payments\Http\RequestEntity\ClaimPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimUploadPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;

/**
 * Interface represents payever B2B API Connector
 */
interface B2BApiClientInterface extends ApiClientInterface
{
    /**
     * Search company
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/company-search Documentation
     *
     * @param CompanySearchRequest $companySearchRequest
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function companySearchRequest(CompanySearchRequest $companySearchRequest): ResponseInterface;

    /**
     * Get company credit
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/check-credit-line Documentation
     *
     * @param CompanyCreditRequest $companyCreditRequest
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function companyCreditRequest(CompanyCreditRequest $companyCreditRequest): ResponseInterface;

    /**
     * Sends a request to settle payment
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/settle-invoice Documentation
     *
     * @param string      $paymentId Payment ID
     * @param string|null $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function settlePaymentRequest(
        string $paymentId,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to invoice payment
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/partial-settle-invoice Documentation
     *
     * @param string      $paymentId Payment ID
     * @param float|null  $amount
     * @param null|string $uniqueIdentifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function invoicePaymentRequest(
        string $paymentId,
        ?float $amount = null,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to claim payment
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/claim-invoice Documentation
     *
     * @param string              $paymentId Payment ID
     * @param ClaimPaymentRequest $paymentRequest Specify the claim payment request.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function claimPaymentRequest(string $paymentId, ClaimPaymentRequest $paymentRequest): ResponseInterface;

    /**
     * Sends a request to claim upload payment
     *
     * @link https://docs.payever.org/api/payments/v3/b2b-services/upload-claim Documentation
     *
     * @param string                    $paymentId Payment ID
     * @param ClaimUploadPaymentRequest $paymentRequest Specify the claim payment request.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function claimUploadPaymentRequest(
        string $paymentId,
        ClaimUploadPaymentRequest $paymentRequest
    ): ResponseInterface;
}
