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

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * Interface describes functions of ResponseInterface
 */
interface ResponseInterface
{
    /**
     * Loads response object
     *
     * @param array|string|object $data
     *
     * @return $this
     */
    public function load($data): ResponseInterface;

    /**
     * Returns RequestInterface Entity used
     *
     * @return RequestEntity|null
     */
    public function getRequestEntity(): ?RequestEntity;

    /**
     * Sets RequestInterface Entity
     *
     * @param RequestEntity $requestEntity
     *
     * @return $this
     */
    public function setRequestEntity(RequestEntity $requestEntity): ResponseInterface;

    /**
     * Returns ResponseInterface Entity used
     *
     * @return ResponseEntity
     */
    public function getResponseEntity(): ResponseEntity;

    /**
     * Sets ResponseInterface Entity
     *
     * @param ResponseEntity $responseEntity
     *
     * @return $this
     */
    public function setResponseEntity(ResponseEntity $responseEntity): ResponseInterface;
}
