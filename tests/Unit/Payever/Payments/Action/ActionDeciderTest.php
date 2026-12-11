<?php

namespace Payever\Tests\Unit\Payever\Payments\Action;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Http\Response;
use Payever\Sdk\Payments\Action\ActionDecider;
use Payever\Sdk\Payments\Action\ActionDeciderInterface;
use Payever\Sdk\Payments\Action\ActionNotAllowedException;
use Payever\Sdk\Payments\Base\PaymentsApiClientInterface;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\GetTransactionResult;

/**
 * Class ActionDeciderTest
 *
 * @see \Payever\Sdk\Payments\Action\ActionDecider
 */
class ActionDeciderTest extends TestCase
{
    private const PAYMENT_ID = '3d9f0c5e-8a41-4b6e-9f27-1c2b7a6e5d40';

    /** @var PaymentsApiClientInterface|MockObject */
    private $api;

    /** @var ActionDecider */
    private $actionDecider;

    /**
     * {@inheritDoc}
     */
    protected function setUp(): void
    {
        $this->api = $this->getMockForAbstractClass(PaymentsApiClientInterface::class);
        $this->actionDecider = new ActionDecider($this->api);
    }

    public function testIsActionAllowed()
    {
        $this->mockActions([
            new \stdClass(),
            (object) ['action' => ActionDeciderInterface::ACTION_REFUND, 'enabled' => true],
        ], 1);

        $this->assertTrue(
            $this->actionDecider->isActionAllowed(self::PAYMENT_ID, ActionDeciderInterface::ACTION_REFUND)
        );
    }

    public function testMissingActionsMeanNothingIsAllowed()
    {
        $this->mockActions(null, 3);

        $this->assertFalse($this->actionDecider->isActionAllowed(self::PAYMENT_ID, 'refund', false));
        $this->assertFalse($this->actionDecider->isPartialActionAllowed(self::PAYMENT_ID, 'refund', false));

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Action', 'refund'));
        $this->actionDecider->isRefundAllowed(self::PAYMENT_ID);
    }

    /**
     * @dataProvider missingResultProvider
     */
    public function testMissingResultThrowsEvenWithoutThrowException($body)
    {
        $response = new Response();
        $response->setResponseEntity(new GetTransactionResponse());
        $response->load($body);
        $this->api->expects($this->once())
            ->method('getTransactionRequest')
            ->with(self::PAYMENT_ID)
            ->willReturn($response);

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage(sprintf('Transaction "%s" was not found in the API response', self::PAYMENT_ID));
        $this->actionDecider->isActionAllowed(self::PAYMENT_ID, 'refund', false);
    }

    /**
     * @return array
     */
    public static function missingResultProvider(): array
    {
        return [
            'null result' => ['{"result":null}'],
            'empty result' => ['{"result":{}}'],
        ];
    }

    public function testMissingActionsMeanNoPartialActionIsAllowed()
    {
        $this->mockActions(null, 1);

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Partial action', 'refund'));
        $this->actionDecider->isPartialRefundAllowed(self::PAYMENT_ID);
    }

    public function testActionIsCheckedOnRetrievedTransactionWithoutApiRequest()
    {
        $this->api->expects($this->never())->method('getTransactionRequest');
        $transaction = $this->createTransaction([
            ['action' => 'refund', 'enabled' => true, 'partialAllowed' => true],
            ['action' => 'cancel', 'enabled' => false, 'partialAllowed' => true],
            ['action' => 'shipping_goods', 'enabled' => true, 'partialAllowed' => false],
        ]);

        $this->assertTrue($this->actionDecider->isActionAllowedForTransaction($transaction, 'refund'));
        $this->assertTrue($this->actionDecider->isActionAllowedForTransaction($transaction, 'shipping_goods'));
        $this->assertFalse($this->actionDecider->isActionAllowedForTransaction($transaction, 'cancel', false));
        $this->assertTrue($this->actionDecider->isPartialActionAllowedForTransaction($transaction, 'refund'));
        $this->assertFalse(
            $this->actionDecider->isPartialActionAllowedForTransaction($transaction, 'shipping_goods', false)
        );
        $this->assertFalse($this->actionDecider->isPartialActionAllowedForTransaction($transaction, 'cancel', false));
    }

    public function testNotAllowedActionOnRetrievedTransactionThrowsWithTransactionId()
    {
        $transaction = $this->createTransaction([]);

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Action', 'refund'));
        $this->actionDecider->isActionAllowedForTransaction($transaction, 'refund');
    }

    public function testNotAllowedPartialActionOnRetrievedTransactionThrowsWithTransactionId()
    {
        $transaction = $this->createTransaction(null);

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Partial action', 'refund'));
        $this->actionDecider->isPartialActionAllowedForTransaction($transaction, 'refund');
    }

    public function testEmptyActionOnRetrievedTransactionIsRejected()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction action must not be empty');
        $this->actionDecider->isActionAllowedForTransaction($this->createTransaction([]), '');
    }

    /**
     * @param string $paymentId
     * @param string $transactionAction
     * @param string $message
     *
     * @dataProvider invalidArgumentsProvider
     */
    public function testInvalidArgumentsAreRejectedBeforeApiRequest($paymentId, $transactionAction, $message)
    {
        $this->api->expects($this->never())->method('getTransactionRequest');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        $this->actionDecider->isActionAllowed($paymentId, $transactionAction, false);
    }

    /**
     * @param string $paymentId
     * @param string $transactionAction
     * @param string $message
     *
     * @dataProvider invalidArgumentsProvider
     */
    public function testInvalidPartialArgumentsAreRejectedBeforeApiRequest($paymentId, $transactionAction, $message)
    {
        $this->api->expects($this->never())->method('getTransactionRequest');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        $this->actionDecider->isPartialActionAllowed($paymentId, $transactionAction, false);
    }

    public function testEmptyPartialActionOnRetrievedTransactionIsRejected()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction action must not be empty');
        $this->actionDecider->isPartialActionAllowedForTransaction($this->createTransaction([]), '');
    }

    /**
     * @return array
     */
    public static function invalidArgumentsProvider()
    {
        return [
            'empty payment id' => ['', 'refund', 'Payment id must not be empty'],
            'empty action' => [self::PAYMENT_ID, '', 'Transaction action must not be empty'],
            'both empty' => ['', '', 'Transaction action must not be empty'],
        ];
    }

    /**
     * @param string $method
     * @param string $action
     *
     * @dataProvider shortcutProvider
     */
    public function testShortcutIsTrueWhenItsActionIsEnabled($method, $action)
    {
        $this->mockActions([(object) ['action' => $action, 'enabled' => true]], 1);

        $this->assertTrue($this->actionDecider->{$method}(self::PAYMENT_ID));
    }

    /**
     * Enabling every other action does not make this one allowed.
     *
     * @param string $method
     * @param string $action
     *
     * @dataProvider shortcutProvider
     */
    public function testShortcutChecksOnlyItsOwnAction($method, $action)
    {
        $this->mockActions($this->allActionsExcept($action, false), 2);

        $this->assertFalse($this->actionDecider->{$method}(self::PAYMENT_ID, false));

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Action', $action));
        $this->actionDecider->{$method}(self::PAYMENT_ID);
    }

    /**
     * @param string $method
     * @param string $action
     *
     * @dataProvider partialShortcutProvider
     */
    public function testPartialShortcutIsTrueWhenItsActionIsPartiallyAllowed($method, $action)
    {
        $this->mockActions([(object) ['action' => $action, 'enabled' => true, 'partialAllowed' => true]], 1);

        $this->assertTrue($this->actionDecider->{$method}(self::PAYMENT_ID));
    }

    /**
     * @param string $method
     * @param string $action
     *
     * @dataProvider partialShortcutProvider
     */
    public function testPartialShortcutChecksOnlyItsOwnAction($method, $action)
    {
        $actions = $this->allActionsExcept($action, true);
        // The action itself is enabled, but only in full.
        $actions[] = (object) ['action' => $action, 'enabled' => true, 'partialAllowed' => false];
        $this->mockActions($actions, 2);

        $this->assertFalse($this->actionDecider->{$method}(self::PAYMENT_ID, false));

        $this->expectException(ActionNotAllowedException::class);
        $this->expectExceptionMessage($this->notAllowedMessage('Partial action', $action));
        $this->actionDecider->{$method}(self::PAYMENT_ID);
    }

    /**
     * @return array Shortcut method and the action it checks.
     */
    public static function shortcutProvider()
    {
        return [
            'cancel' => ['isCancelAllowed', ActionDeciderInterface::ACTION_CANCEL],
            'invoice' => ['isInvoiceAllowed', ActionDeciderInterface::ACTION_INVOICE],
            'refund' => ['isRefundAllowed', ActionDeciderInterface::ACTION_REFUND],
            'shipping goods' => ['isShippingAllowed', ActionDeciderInterface::ACTION_SHIPPING_GOODS],
            'claim' => ['isClaimAllowed', ActionDeciderInterface::ACTION_CLAIM],
            'claim upload' => ['isClaimUploadAllowed', ActionDeciderInterface::ACTION_CLAIM_UPLOAD],
            'settle' => ['isSettleAllowed', ActionDeciderInterface::ACTION_SETTLE],
        ];
    }

    /**
     * @return array Partial shortcut method and the action it checks.
     */
    public static function partialShortcutProvider()
    {
        return [
            'cancel' => ['isPartialCancelAllowed', ActionDeciderInterface::ACTION_CANCEL],
            'invoice' => ['isPartialInvoiceAllowed', ActionDeciderInterface::ACTION_INVOICE],
            'refund' => ['isPartialRefundAllowed', ActionDeciderInterface::ACTION_REFUND],
            'shipping goods' => ['isPartialShippingAllowed', ActionDeciderInterface::ACTION_SHIPPING_GOODS],
        ];
    }

    /**
     * @param string $action
     * @param bool   $partial
     *
     * @return \stdClass[] Every action constant except $action, enabled.
     */
    private function allActionsExcept($action, $partial)
    {
        $constants = (new \ReflectionClass(ActionDeciderInterface::class))->getConstants();
        $actions = [];
        foreach ($constants as $name => $value) {
            if (strpos($name, 'ACTION_') === 0 && $value !== $action) {
                $actions[] = (object) ['action' => $value, 'enabled' => true, 'partialAllowed' => $partial];
            }
        }

        return $actions;
    }

    /**
     * @param array|null $actions
     *
     * @return GetTransactionResult
     */
    private function createTransaction($actions)
    {
        $transaction = new GetTransactionResult(['id' => self::PAYMENT_ID]);
        if (null !== $actions) {
            $transaction->setActions(array_map(function (array $action) {
                return (object) $action;
            }, $actions));
        }

        return $transaction;
    }

    /**
     * @param string $prefix "Action" or "Partial action".
     * @param string $action
     *
     * @return string
     */
    private function notAllowedMessage($prefix, $action)
    {
        return sprintf('%s "%s" is not allowed for payment id "%s"', $prefix, $action, self::PAYMENT_ID);
    }

    /**
     * Makes the API return a decoded transaction response with the given actions.
     *
     * @param \stdClass[]|null $actions
     * @param int              $calls
     */
    private function mockActions($actions, $calls)
    {
        $response = new Response();
        $response->setResponseEntity(new GetTransactionResponse());
        $response->load(json_encode(['result' => ['id' => self::PAYMENT_ID, 'actions' => $actions]]));

        $this->api->expects($this->exactly($calls))
            ->method('getTransactionRequest')
            ->with(self::PAYMENT_ID)
            ->willReturn($response);
    }
}
