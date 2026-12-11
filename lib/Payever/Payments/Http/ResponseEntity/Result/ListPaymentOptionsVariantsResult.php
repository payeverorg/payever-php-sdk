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

namespace Payever\Sdk\Payments\Http\ResponseEntity\Result;

use Payever\Sdk\Payments\Http\MessageEntity\PaymentOptionVariantEntity;

/**
 * @method PaymentOptionVariantEntity[] getVariants()
 * @method $this                        setVariants(PaymentOptionVariantEntity[]|array|null $variants)
 */
class ListPaymentOptionsVariantsResult extends ListPaymentOptionsResult
{
    /** @var array|PaymentOptionVariantEntity[] $variants */
    protected $variants = [];

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'variants' => [PaymentOptionVariantEntity::class, []],
        ]);
    }
}
