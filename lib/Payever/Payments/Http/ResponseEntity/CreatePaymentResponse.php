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
use Payever\Sdk\Payments\Http\ResponseEntity\Call\CreatePaymentCall;

/**
 * This class represents Create Payment ResponseInterface Entity
 *
 * @method string                 getRedirectUrl()
 * @method $this                  setRedirectUrl(string $url)
 * @method CreatePaymentCall      getCall()
 * @method $this                  setCall(CreatePaymentCall|array|object|null $call)
 */
class CreatePaymentResponse extends ResponseEntity
{
    /** @var string $redirectUrl */
    protected $redirectUrl;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'call' => CreatePaymentCall::class,
        ]);
    }
}
