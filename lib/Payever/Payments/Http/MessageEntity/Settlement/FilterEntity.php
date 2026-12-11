<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\MessageEntity\Settlement;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\Filter\PaymentMethodEntity;

/**
 * @method string                getStartDate()
 * @method string                getEndDate()
 * @method string                getCurrency()
 * @method string                getOperationType()
 * @method PaymentMethodEntity[] getPaymentMethods()
 * @method string                getSettlementStatus()
 * @method self                  setStartDate(string $startDate)
 * @method self                  setEndDate(string $endDate)
 * @method self                  setCurrency(string $currency)
 * @method self                  setOperationType(string $operationType)
 * @method self                  setSettlementStatus(string $settlementStatus)
 */
class FilterEntity extends MessageEntity
{
    /** @var string $startDate */
    protected $startDate;

    /** @var string $endDate */
    protected $endDate;

    /** @var string $currency */
    protected $currency;

    /** @var string $operationType */
    protected $operationType;

    /** @var PaymentMethodEntity[] $paymentMethods */
    protected $paymentMethods;

    /** @var string $settlementStatus */
    protected $settlementStatus;

    /**
     * @param PaymentMethodEntity[]|string[]|array|null $paymentMethods
     *
     * @return self
     */
    public function setPaymentMethods($paymentMethods): self
    {
        if (!$paymentMethods) {
            $this->paymentMethods = null;

            return $this;
        }

        if (!is_array($paymentMethods)) {
            return $this;
        }

        $this->paymentMethods = [];
        foreach ($paymentMethods as $name) {
            if (!$name) {
                continue;
            }

            if ($name instanceof PaymentMethodEntity) {
                $this->paymentMethods[] = $name;
                continue;
            }

            if (is_array($name) || is_object($name)) {
                $this->paymentMethods[] = new PaymentMethodEntity($name);
                continue;
            }

            $paymentMethod = new PaymentMethodEntity();
            $paymentMethod->setName($name);
            $this->paymentMethods[] = $paymentMethod;
        }

        return $this;
    }
}
