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
use Payever\Sdk\Core\Exception\FileException;
use Payever\Sdk\Core\Exception\TransportException;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;

/**
 * Interface represents payever Point of Sale API Connector
 */
interface POSApiClientInterface extends ApiClientInterface
{
    /**
     * Sends a request to verify payment
     *
     * @link https://docs.payever.org/api/payments/v3/pos-services/verify Documentation
     *
     * @param string               $paymentId Payment ID
     * @param VerifyPaymentRequest $paymentRequest
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function verifyPaymentRequest(string $paymentId, VerifyPaymentRequest $paymentRequest): ResponseInterface;

    /**
     * Sends a request to update reference payment
     *
     * @link https://docs.payever.org/api/payments/v3/pos-services/update-reference Documentation
     *
     * @param string      $paymentId Payment ID
     * @param string      $reference Reference Number
     * @param string|null $uniqueIdentifier Action Identifier
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function updateReferenceRequest(
        string $paymentId,
        string $reference,
        ?string $uniqueIdentifier = null
    ): ResponseInterface;

    /**
     * Sends a request to download contract
     *
     * @link https://docs.payever.org/api/payments/v3/pos-services/download-contract Documentation
     *
     * @param string $paymentMethod Payment Method
     * @param string $paymentId Payment ID
     * @param string $savePath File Path
     *
     * @return void
     *
     * @throws \InvalidArgumentException If $paymentMethod or $paymentId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     * @throws FileException If the file cannot be saved to $savePath.
     */
    public function downloadContractRequest(string $paymentMethod, string $paymentId, string $savePath): void;
}
