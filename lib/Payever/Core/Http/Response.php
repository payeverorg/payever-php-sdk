<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Http
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http;

use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Helper\StringHelper;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * This class represents ResponseInterface
 * The Response class handles HTTP responses, loading data, and interacting with RequestEntity and ResponseEntity
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class Response implements ResponseInterface
{
    /** @var array|string|object $data */
    protected $data;

    /** @var RequestEntity $requestEntity */
    protected $requestEntity;

    /** @var ResponseEntity $responseEntity */
    protected $responseEntity;

    /**
     * ResponseInterface constructor
     */
    public function __construct()
    {
        $this->responseEntity = new ResponseEntity();
    }

    /**
     * {@inheritdoc}
     */
    public function load($data): ResponseInterface
    {
        $this->data = $data;

        $this
            ->getResponseEntity()
            ->load($data ? StringHelper::jsonDecode($this->data) : [])
        ;

        return $this;
    }

    /**
     * Returns data from ResponseInterface
     *
     * @return array|string|object
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * {@inheritdoc}
     */
    public function getRequestEntity(): ?RequestEntity
    {
        return $this->requestEntity;
    }

    /**
     * {@inheritdoc}
     */
    public function setRequestEntity(RequestEntity $requestEntity): ResponseInterface
    {
        $this->requestEntity = $requestEntity;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getResponseEntity(): ResponseEntity
    {
        return $this->responseEntity;
    }

    /**
     * {@inheritdoc}
     */
    public function setResponseEntity(ResponseEntity $responseEntity): ResponseInterface
    {
        $this->responseEntity = $responseEntity;

        return $this;
    }

    /**
     * Returns if ResponseInterface is successful
     *
     * @return bool
     */
    public function isSuccessful(): bool
    {
        return $this->getResponseEntity()->isSuccessful();
    }

    /**
     * Returns if ResponseInterface is failed
     *
     * @return bool
     */
    public function isFailed(): bool
    {
        return $this->getResponseEntity()->isFailed();
    }
}
