<?php

/**
 * PHP version 7.1 and later
 *
 * @category  RequestEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents List Subscriptions Request Entity. It is sent as query parameters.
 *
 * @method int   getLimit()
 * @method int   getPage()
 * @method $this setLimit(int $limit)
 * @method $this setPage(int $page)
 */
class ListSubscriptionsRequest extends RequestEntity
{
    /** @var int $limit */
    protected $limit;

    /** @var int $page */
    protected $page;

    /**
     * Returns the query string.
     *
     * @return string
     */
    public function toQueryString(): string
    {
        return http_build_query($this->toArray());
    }
}
