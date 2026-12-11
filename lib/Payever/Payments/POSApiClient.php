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
use Payever\Sdk\Payments\Base\POSApiClientInterface;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateReferenceRequest;
use Payever\Sdk\Payments\Http\RequestEntity\VerifyPaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;

/**
 * This class represents payever Point of Sale API Connector
 * This endpoint is available only for Point of Sale payments.
 */
class POSApiClient extends ApiClient implements POSApiClientInterface
{
    public const SUB_URL_POS_VERIFY = 'api/payment/verify/{paymentId}';
    public const SUB_URL_POS_UPDATE = 'api/payment/edit/{paymentId}';
    public const SUB_URL_POS_DOWNLOAD_CONTRACT = '{paymentMethod}/download-contract/{paymentId}?token={token}';

    /**
     * {@inheritdoc}
     */
    public function verifyPaymentRequest(string $paymentId, VerifyPaymentRequest $paymentRequest): ResponseInterface
    {
        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_POS_VERIFY, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($paymentRequest)
            ->setResponseEntity(new PaymentResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function updateReferenceRequest(
        string $paymentId,
        string $reference,
        ?string $uniqueIdentifier = null
    ): ResponseInterface {
        $updateRequest = new UpdateReferenceRequest(['reference' => $reference]);

        $request = RequestBuilder::post()
            ->setUrl($this->url(self::SUB_URL_POS_UPDATE, $paymentId))
            ->setContentTypeJson()
            ->setRequestEntity($updateRequest)
            ->setResponseEntity(new PaymentResponse())
            ->addIdempotencyHeader($uniqueIdentifier)
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_ACTIONS);
    }

    /**
     * {@inheritdoc}
     */
    public function downloadContractRequest(string $paymentMethod, string $paymentId, string $savePath): void
    {
        $this->getConfiguration()->assertLoaded();

        $token = $this->getToken(OauthTokenInterface::SCOPE_CREATE_PAYMENT)->getAccessToken();
        $url = $this->url(self::SUB_URL_POS_DOWNLOAD_CONTRACT, $paymentMethod, $paymentId, $token);

        $this->download($url, $savePath);
    }
}
