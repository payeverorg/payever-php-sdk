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

use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\TermsPaymentFormFieldEntity;

/**
 * This class represents Terms Payment Result
 *
 * @method string                        getLegalText()
 * @method TermsPaymentFormFieldEntity[] getForm()
 * @method $this                         setLegalText(string $riskOrgId)
 * @method $this                         setForm(TermsPaymentFormFieldEntity[]|array|null $form)
 */
class TermsPaymentResult extends ResultEntity
{
    /** @var string $legalText */
    protected $legalText;

    /** @var TermsPaymentFormFieldEntity[] $form */
    protected $form;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'form' => [TermsPaymentFormFieldEntity::class, []],
        ];
    }
}
