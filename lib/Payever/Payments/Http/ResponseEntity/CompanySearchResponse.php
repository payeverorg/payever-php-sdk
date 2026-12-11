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

use Payever\Sdk\Core\Base\MessageEntityInterface;
use Payever\Sdk\Core\Helper\DataHelper;
use Payever\Sdk\Core\Http\MessageEntity\CallEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\CompanySearchResult;

/**
 * This class represents CompanySearch ResponseInterface Entity
 *
 * @method CompanySearchResult|CompanySearchResult[]|null getResult()
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class CompanySearchResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    public function load($data): MessageEntityInterface
    {
        if (!$this->hasKey($data, 'result')) {
            $data = ['result' => $data];
        }

        return parent::load($data);
    }

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        // setResult() converts the result itself, as it is a list or one company
        return ['call' => CallEntity::class];
    }

    /**
     * Sets one company, or the list of companies when the API returns a list.
     *
     * @param CompanySearchResult|CompanySearchResult[]|array|object|null $result
     *
     * @return $this
     */
    public function setResult($result): self
    {
        // The API returns a list of companies as an array or one company as an object
        if (is_array($result)) {
            $this->result = DataHelper::getEntityList($result, CompanySearchResult::class) ?? [];

            return $this;
        }

        $this->result = DataHelper::getEntityInstance($result, CompanySearchResult::class);

        return $this;
    }
}
