<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\ResponseEntity;

use Payever\Sdk\Core\Base\MessageEntityInterface;
use Payever\Sdk\Core\Helper\DataHelper;
use Payever\Sdk\Core\Http\MessageEntity\CallEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\ResponseEntity\Result\GetCurrenciesResult;

/**
 * This class represents Get Currencies ResponseInterface Entity
 *
 * @method GetCurrenciesResult[] getResult()
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class GetCurrenciesResponse extends ResponseEntity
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
        // setResult() converts the result itself, as it is a list
        return ['call' => CallEntity::class];
    }

    /**
     * Sets the currencies keyed by their code, e.g. "EUR".
     *
     * @param GetCurrenciesResult[]|array|null $result
     *
     * @return $this
     */
    public function setResult($result): self
    {
        $this->result = [];

        $currencies = DataHelper::getEntityList($result, GetCurrenciesResult::class) ?? [];
        foreach ($currencies as $entity) {
            if ($entity->getCode()) {
                $this->result[$entity->getCode()] = $entity;
            }
        }

        return $this;
    }
}
