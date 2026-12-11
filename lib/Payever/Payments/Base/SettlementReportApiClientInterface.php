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
use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FieldEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity;

/**
 * Interface represents payever Settlement Report API Connector
 */
interface SettlementReportApiClientInterface extends ApiClientInterface
{
    /**
     * Generates a settlement report for all payments.
     *
     * @link https://docs.payever.org/api/payments/v3/settlement-files/create-settlement-report Documentation
     *
     * @param FilterEntity|array  $filter
     * @param FieldEntity[]|array $fields
     * @param string              $format
     * @param int                 $page Page number, 0 for no pagination. JSON format only.
     * @param int                 $limit Items per page, used when $page is set. JSON format only.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If pagination is requested for a format other than JSON.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function createSettlementReport(
        $filter,
        $fields,
        string $format = Format::JSON,
        int $page = 0,
        int $limit = 20
    ): ResponseInterface;

    /**
     * Generates a settlement report for a specific payment reference.
     *
     * @link https://docs.payever.org/api/payments/v3/settlement-files/payment-reference-settlement Documentation
     *
     * @param string              $reference
     * @param FilterEntity|array  $filter
     * @param FieldEntity[]|array $fields
     * @param string              $format
     * @param int                 $page Page number, 0 for no pagination. JSON format only.
     * @param int                 $limit Items per page, used when $page is set. JSON format only.
     *
     * @return ResponseInterface
     *
     * @throws ValidationException If the request misses required fields or has invalid data.
     * @throws \InvalidArgumentException If $reference is empty or pagination is requested for a non-JSON format.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrieveSettlementReportByReference(
        string $reference,
        $filter,
        $fields,
        string $format = Format::JSON,
        int $page = 0,
        int $limit = 20
    ): ResponseInterface;

    /**
     * Retrieves a settlement report by its ID.
     *
     * @link https://docs.payever.org/api/payments/v3/settlement-files/retrieve-settlement-report Documentation
     *
     * @param string $reportId The unique identifier of the settlement report.
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $reportId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrieveSettlementReport(string $reportId): ResponseInterface;

    /**
     * Retrieves the raw contents of a settlement report by its ID.
     *
     * @link https://docs.payever.org/api/payments/v3/settlement-files/retrieve-settlement-report Documentation
     *
     * @param string $reportId The identifier of the settlement report to retrieve.
     *
     * @return string
     *
     * @throws \InvalidArgumentException If $reportId is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function retrieveSettlementReportContents(string $reportId): string;
}
