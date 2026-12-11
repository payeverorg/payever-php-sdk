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
use Payever\Sdk\Core\Http\MessageEntity\DynamicEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * This class represents Retrieve Api Call Entity
 *
 * @method DynamicEntity      getCall()
 * @method $this              setCall(DynamicEntity|array|object|null $call)
 */
class RetrieveApiCallResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'call' => DynamicEntity::class,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function load($data): MessageEntityInterface
    {
        if (!$this->hasKey($data, 'call')) {
            $data = ['call' => $data];
        }

        return parent::load($data);
    }
}
