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
use Payever\Sdk\Payments\Http\ResponseEntity\Result\SubscriptionResult;

/**
 * This class represents List Subscriptions Response Entity
 *
 * @method SubscriptionResult[] getResult()
 * @method int                  getLimit()
 * @method int                  getPage()
 * @method int                  getTotal()
 * @method $this                setLimit(int $limit)
 * @method $this                setPage(int $page)
 * @method $this                setTotal(int $total)
 * @method $this                setResult(SubscriptionResult[]|array|null $result)
 */
class ListSubscriptionsResponse extends ResponseEntity
{
    /** @var int $limit */
    protected $limit;

    /** @var int $page */
    protected $page;

    /** @var int $total */
    protected $total;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'result' => [SubscriptionResult::class, []],
        ]);
    }

    /**
     * Sets the subscriptions from the "items" key.
     *
     * @param array|object $items
     *
     * @return $this
     */
    public function setItems($items): self
    {
        $this->setResult($items);

        return $this;
    }
}
