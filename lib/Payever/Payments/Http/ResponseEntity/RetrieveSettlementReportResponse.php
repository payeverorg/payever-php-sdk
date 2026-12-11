<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\ResponseEntity;

use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\RetrieveSettlementReportResultEntity;

/**
 * @method int   getLimit()
 * @method self  setLimit(int $limit)
 * @method int   getPage()
 * @method self  setPage(int $page)
 * @method int   getTotal()
 * @method self  setTotal(int $total)
 * @method int   getTotalPages()
 * @method self  setTotalPages(int $totalPages)
 * @method RetrieveSettlementReportResultEntity[] getResult()
 * @method $this setResult(RetrieveSettlementReportResultEntity[]|array|null $result)
 */
class RetrieveSettlementReportResponse extends ResponseEntity
{
    /** @var int $limit */
    protected $limit;

    /** @var int $page */
    protected $page;

    /** @var int $total */
    protected $total;

    /** @var int $totalPages */
    protected $totalPages;

    /** @var array $result */
    protected $result;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'result' => [RetrieveSettlementReportResultEntity::class, []],
        ]);
    }
}
