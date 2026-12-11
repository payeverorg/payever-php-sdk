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
use Payever\Sdk\Payments\Http\ResponseEntity\Call\ListPaymentOptionsCall;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentOptionsVariantsResult;

/**
 * This class represents List Payment Options ResponseInterface Entity
 *
 * @method ListPaymentOptionsCall                   getCall()
 * @method array|ListPaymentOptionsVariantsResult[] getResult()
 * @method $this                                    setCall(ListPaymentOptionsCall|array|object|null $call)
 * @method $this                                    setResult(ListPaymentOptionsVariantsResult[]|array $result)
 */
class ListPaymentOptionsWithVariantsResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'call' => ListPaymentOptionsCall::class,
            'result' => [ListPaymentOptionsVariantsResult::class, []],
        ]);
    }
}
