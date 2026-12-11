<?php

/**
 * PHP version 7.1 and later
 *
 * @category  RequestEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Enum\Status;

/**
 * This class represents List Payments RequestInterface Entity
 *
 * @method string         getAccessToken()
 * @method string         getPaymentMethod()
 * @method \DateTime|null getDate()
 * @method string         getCurrency()
 * @method string         getState()
 * @method int            getLimit()
 * @method $this          setAccessToken(string $token)
 * @method $this          setPaymentMethod(string $method)
 * @method $this          setCurrency(string $currency)
 * @method $this          setState(string $state)
 * @method $this          setLimit(int $limit)
 * @method $this          setDate(\DateTimeInterface|string|null $date)
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class ListPaymentsRequest extends RequestEntity
{
    /** @var string $accessToken */
    protected $accessToken;

    /** @var string $paymentMethod */
    protected $paymentMethod;

    /** @var \DateTime|null $date */
    protected $date;

    /** @var string $currency */
    protected $currency;

    /** @var string $state */
    protected $state;

    /** @var int $limit */
    protected $limit;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'date' => FieldType::DATETIME,
            'limit' => FieldType::INT,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function isValid(): bool
    {
        $hasValidState = !$this->state || in_array($this->state, Status::enum(), true);

        return parent::isValid() && $hasValidState;
    }
}
