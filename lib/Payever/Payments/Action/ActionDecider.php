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

use InvalidArgumentException;
use Payever\Sdk\Payments\Base\PaymentsApiClientInterface;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\GetTransactionResult;
use UnexpectedValueException;

/**
 * This class represents payment actions used in payever API
 * The ActionDecider class manages and checks the allowed actions
 */
class ActionDecider implements ActionDeciderInterface
{
    /** @var PaymentsApiClientInterface $api */
    protected $api;

    /**
     * ActionDecider constructor.
     *
     * @param PaymentsApiClientInterface $api
     */
    public function __construct(PaymentsApiClientInterface $api)
    {
        $this->api = $api;
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isActionAllowed(string $paymentId, string $transactionAction, bool $throwException = true): bool
    {
        $this->assertArguments($transactionAction, $paymentId);

        $transaction = $this->getTransaction($paymentId);

        return $this->isActionAllowedForTransaction($transaction, $transactionAction, $throwException);
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isActionAllowedForTransaction(
        GetTransactionResult $transaction,
        string $transactionAction,
        bool $throwException = true
    ): bool {
        $this->assertTransactionAction($transactionAction);

        if (in_array($transactionAction, $this->getEnabledActions($transaction), true)) {
            return true;
        }

        return $this->assertFound($throwException, $transactionAction, (string) $transaction->getId());
    }

    /**
     * Check if the cancel action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isCancelAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_CANCEL, $throwException);
    }

    /**
     * Check if the invoice action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isInvoiceAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_INVOICE, $throwException);
    }

    /**
     * Check if the refund action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isRefundAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_REFUND, $throwException);
    }

    /**
     * Check if the shipping goods action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isShippingAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_SHIPPING_GOODS, $throwException);
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialActionAllowed(
        string $paymentId,
        string $transactionAction,
        bool $throwException = true
    ): bool {
        $this->assertArguments($transactionAction, $paymentId);

        $transaction = $this->getTransaction($paymentId);

        return $this->isPartialActionAllowedForTransaction($transaction, $transactionAction, $throwException);
    }

    /**
     * {@inheritDoc}
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function isPartialActionAllowedForTransaction(
        GetTransactionResult $transaction,
        string $transactionAction,
        bool $throwException = true
    ): bool {
        $this->assertTransactionAction($transactionAction);

        $actions = $transaction->getActions() ?: [];

        foreach ($actions as $action) {
            if (!is_object($action) || !isset($action->action, $action->enabled) || !(bool) $action->enabled) {
                continue;
            }

            if (
                $transactionAction === $action->action &&
                property_exists($action, 'partialAllowed') &&
                $action->partialAllowed
            ) {
                return true;
            }
        }

        if ($throwException) {
            throw new ActionNotAllowedException(sprintf(
                'Partial action "%s" is not allowed for payment id "%s"',
                $transactionAction,
                (string) $transaction->getId()
            ));
        }

        return false;
    }

    /**
     * Check if the partial cancel action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialCancelAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isPartialActionAllowed(
            $paymentId,
            static::ACTION_CANCEL,
            $throwException
        );
    }

    /**
     * Check if the partial invoice action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialInvoiceAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isPartialActionAllowed(
            $paymentId,
            static::ACTION_INVOICE,
            $throwException
        );
    }

    /**
     * Check if the partial refund action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialRefundAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isPartialActionAllowed(
            $paymentId,
            static::ACTION_REFUND,
            $throwException
        );
    }

    /**
     * Check if the partial shipping goods action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isPartialShippingAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isPartialActionAllowed(
            $paymentId,
            static::ACTION_SHIPPING_GOODS,
            $throwException
        );
    }

    /**
     * Check if the claim upload action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isClaimUploadAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_CLAIM_UPLOAD, $throwException);
    }

    /**
     * Check if the claim action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isClaimAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_CLAIM, $throwException);
    }

    /**
     * Check if the settle action for the transaction is allowed
     *
     * @param string $paymentId
     * @param bool   $throwException
     *
     * @return bool
     *
     * @throws ActionNotAllowedException If $throwException is true and the action is not allowed.
     *
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function isSettleAllowed(string $paymentId, bool $throwException = true): bool
    {
        return $this->isActionAllowed($paymentId, static::ACTION_SETTLE, $throwException);
    }

    /**
     * Fetches the transaction from the API.
     *
     * @param string $paymentId
     *
     * @return GetTransactionResult
     *
     * @throws UnexpectedValueException If the API response has no transaction.
     * @throws \Exception
     */
    protected function getTransaction(string $paymentId): GetTransactionResult
    {
        $response = $this->api->getTransactionRequest($paymentId);
        /** @var GetTransactionResponse $getTransactionEntity */
        $getTransactionEntity = $response->getResponseEntity();

        // An empty result when the response has no transaction
        $transaction = $getTransactionEntity->getResult();
        if (!$transaction->toArray()) {
            throw new UnexpectedValueException(
                sprintf('Transaction "%s" was not found in the API response', $paymentId)
            );
        }

        return $transaction;
    }

    /**
     * @param GetTransactionResult $transaction
     *
     * @return string[]
     */
    protected function getEnabledActions(GetTransactionResult $transaction): array
    {
        $actions = $transaction->getActions() ?: [];

        $enabledActions = [];
        foreach ($actions as $action) {
            if (!is_object($action) || !isset($action->action, $action->enabled) || !(bool) $action->enabled) {
                continue;
            }
            $enabledActions[] = $action->action;
        }

        return $enabledActions;
    }

    /**
     * @param string|null $transactionAction
     * @param string|null $paymentId
     *
     * @throws InvalidArgumentException If the action or the payment ID is empty.
     */
    protected function assertArguments(?string $transactionAction, ?string $paymentId): void
    {
        $this->assertTransactionAction($transactionAction);

        if (empty($paymentId)) {
            throw new InvalidArgumentException('Payment id must not be empty');
        }
    }

    /**
     * @param string|null $transactionAction
     *
     * @throws InvalidArgumentException If the action is empty.
     */
    protected function assertTransactionAction(?string $transactionAction): void
    {
        if (empty($transactionAction)) {
            throw new InvalidArgumentException('Transaction action must not be empty');
        }
    }

    /**
     * @param bool   $throwException
     * @param string $transactionAction
     * @param string $paymentId
     *
     * @return bool
     *
     * @throws ActionNotAllowedException
     */
    protected function assertFound(bool $throwException, string $transactionAction, string $paymentId): bool
    {
        if ($throwException) {
            $message = sprintf(
                'Action "%s" is not allowed for payment id "%s"',
                $transactionAction,
                $paymentId
            );

            throw new ActionNotAllowedException($message);
        }

        return false;
    }
}
