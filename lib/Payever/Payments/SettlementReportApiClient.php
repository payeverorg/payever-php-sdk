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

use InvalidArgumentException;
use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Base\SettlementReportApiClientInterface;
use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CreateSettlementReportResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveSettlementReportResponse;

/**
 * Settlement report API client.
 */
class SettlementReportApiClient extends ApiClient implements SettlementReportApiClientInterface
{
    public const SUB_URL_CREATE_SETTLEMENT_REPORT = 'api/v2/settlement/report';
    public const SUB_URL_CREATE_SETTLEMENT_REPORT_BY_REFERENCE = 'api/v2/settlement/report/{reference}';
    public const SUB_URL_RETRIEVE_SETTLEMENT_REPORT = 'api/settlement/report/{reportId}';

    /**
     * {@inheritdoc}
     */
    public function createSettlementReport(
        $filter,
        $fields,
        string $format = Format::JSON,
        int $page = 0,
        int $limit = 20
    ): ResponseInterface {
        if ($format !== Format::JSON && $page) {
            throw new InvalidArgumentException('Query Parameters are applicable for JSON format only');
        }

        $requestEntity = new CreateSettlementReportRequest();
        $requestEntity
            ->setFilter($filter)
            ->setFields($fields)
            ->setFormat($format);

        $url = $this->url(self::SUB_URL_CREATE_SETTLEMENT_REPORT);
        if ($page) {
            $url .= sprintf('?page=%d&limit=%d', $page, $limit);
        }

        $request = RequestBuilder::post()
            ->setUrl($url)
            ->setContentTypeJson()
            ->setRequestEntity($requestEntity)
            ->setResponseEntity(new CreateSettlementReportResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function retrieveSettlementReportByReference(
        string $reference,
        $filter,
        $fields,
        string $format = Format::JSON,
        int $page = 0,
        int $limit = 20
    ): ResponseInterface {
        if ($format !== Format::JSON && $page) {
            throw new InvalidArgumentException('Query Parameters are applicable for JSON format only');
        }

        $requestEntity = new CreateSettlementReportRequest();
        $requestEntity
            ->setFilter($filter)
            ->setFields($fields)
            ->setFormat($format);

        $url = $this->url(self::SUB_URL_CREATE_SETTLEMENT_REPORT_BY_REFERENCE, $reference);
        if ($page) {
            $url .= sprintf('?page=%d&limit=%d', $page, $limit);
        }

        $request = RequestBuilder::post()
            ->setUrl($url)
            ->setContentTypeJson()
            ->setRequestEntity($requestEntity)
            ->setResponseEntity(new CreateSettlementReportResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function retrieveSettlementReport(string $reportId): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_RETRIEVE_SETTLEMENT_REPORT, $reportId))
            ->setContentTypeJson()
            ->setResponseEntity(new RetrieveSettlementReportResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }

    /**
     * {@inheritdoc}
     */
    public function retrieveSettlementReportContents(string $reportId): string
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_RETRIEVE_SETTLEMENT_REPORT, $reportId))
            ->build();

        return $this->fetch($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }
}
