<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

use Payever\Sdk\Core\Exception\ApiException;
use Payever\Sdk\Core\Exception\TransportException;

/**
 * Describes the functions of CommonApiClient, i.e. endpoints that are not specific to one payever product.
 */
interface CommonApiClientInterface extends ApiClientInterface
{
    /**
     * Returns available Channel Sets
     *
     * @link https://docs.payever.org/api/payments/v3/order-management Documentation
     *
     * @param string $businessUuid Business UUID
     *
     * @return ResponseInterface
     *
     * @throws \InvalidArgumentException If $businessUuid is empty.
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function listChannelSetsRequest(string $businessUuid): ResponseInterface;

    /**
     * Returns currencies available
     *
     * @param string $lang Language in ISO-2 format. Empty uses the API default.
     *
     * @return ResponseInterface
     *
     * @throws ApiException If the API answers with an error.
     * @throws TransportException If no HTTP response was received.
     */
    public function getCurrenciesRequest(string $lang = ''): ResponseInterface;
}
