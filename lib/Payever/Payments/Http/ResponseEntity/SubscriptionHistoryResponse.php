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
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;

/**
 * This class represents Subscription History Response Entity
 *
 * The API returns a plain list of the subscription payments.
 *
 * @method PaymentResult[] getResult()
 * @method $this           setResult(PaymentResult[]|array|null $result)
 */
class SubscriptionHistoryResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'result' => [PaymentResult::class, []],
        ]);
    }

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
}
