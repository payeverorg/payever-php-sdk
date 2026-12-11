<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Enum;

use Payever\Sdk\Core\Base\EnumerableConstants;

/**
 * Payment issuers. An issuer is the provider that processes a payment method offered by more than one provider.
 */
class PaymentIssuer extends EnumerableConstants
{
    public const ISSUER_EDENRED  = 'edenred';
    public const ISSUER_MONIZZE  = 'monizze';
    public const ISSUER_PPRO     = 'ppro';
    public const ISSUER_SODEXO   = 'sodexo';
    public const ISSUER_STRIPE   = 'stripe';
    public const ISSUER_SWEDBANK = 'swedbank';
    public const ISSUER_VERIFONE = 'verifone';
}
