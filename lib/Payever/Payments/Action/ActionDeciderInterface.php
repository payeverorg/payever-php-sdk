<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Action
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Action;

use Payever\Sdk\Payments\Http\ResponseEntity\Result\GetTransactionResult;

/**
 * Interface ActionDeciderInterface
 */
interface ActionDeciderInterface
{
    public const ACTION_AUTHORIZE = 'authorize';
    public const ACTION_CANCEL = 'cancel';
    public const ACTION_INVOICE = 'invoice';
    public const ACTION_CHANGE_AMOUNT = 'change_amount';
    public const ACTION_COLLECTION = 'collection';
    public const ACTION_LATE_PAYMENT = 'late_payment';
    public const ACTION_PAID = 'paid';
    public const ACTION_REMIND = 'remind';
    public const ACTION_REFUND = 'refund';
    public const ACTION_SHIPPING_GOODS = 'shipping_goods';
    public const ACTION_CLAIM = 'claim';
    public const ACTION_CLAIM_UPLOAD = 'claim_upload';
    public const ACTION_SETTLE = 'settle';
    public const ACTION_UPLOAD = 'upload';
    public const ACTION_EDIT = 'edit';

    /**
     * Check if the action for the transaction is allowed
     *
     * @param string $paymentId
     * @param string $transactionAction
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws \InvalidArgumentException If the payment ID or the action is empty.
     * @throws \UnexpectedValueException If the API response has no transaction.
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isActionAllowed(string $paymentId, string $transactionAction, bool $throwException = true): bool;

    /**
     * Check if the partial action for the transaction is allowed
     *
     * @param string $paymentId
     * @param string $transactionAction
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws \InvalidArgumentException If the payment ID or the action is empty.
     * @throws \UnexpectedValueException If the API response has no transaction.
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialActionAllowed(
        string $paymentId,
        string $transactionAction,
        bool $throwException = true
    ): bool;

    /**
     * Checks if the action is allowed for an already retrieved transaction. No API request is made.
     *
     * @param GetTransactionResult $transaction
     * @param string               $transactionAction
     * @param bool                 $throwException
     *
     * @return bool
     *
     * @throws \InvalidArgumentException If the action is empty.
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isActionAllowedForTransaction(
        GetTransactionResult $transaction,
        string $transactionAction,
        bool $throwException = true
    ): bool;

    /**
     * Checks if the partial action is allowed for an already retrieved transaction. No API request is made.
     *
     * @param GetTransactionResult $transaction
     * @param string               $transactionAction
     * @param bool                 $throwException
     *
     * @return bool
     *
     * @throws \InvalidArgumentException If the action is empty.
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialActionAllowedForTransaction(
        GetTransactionResult $transaction,
        string $transactionAction,
        bool $throwException = true
    ): bool;
}
