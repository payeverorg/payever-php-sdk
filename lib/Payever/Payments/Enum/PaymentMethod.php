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
use Payever\Sdk\Payments\Helper\UserAgentHelper;

/**
 * List of available for external integration payever payment methods
 */
class PaymentMethod extends EnumerableConstants
{
    public const METHOD_APPLE_PAY                     = 'apple_pay';
    public const METHOD_BANCONTACT                    = 'bancontact';
    public const METHOD_BIZUM                         = 'bizum';
    public const METHOD_BLIK                          = 'blik';
    public const METHOD_BNPL                          = 'bnpl';
    public const METHOD_CASH                          = 'cash';
    public const METHOD_CREDIT_CARD                   = 'credit_card';
    public const METHOD_DIRECT_DEBIT                  = 'direct_debit';
    public const METHOD_ECOCHEQUE                     = 'ecocheque';
    public const METHOD_EPS                           = 'eps';
    public const METHOD_GOOGLE_PAY                    = 'google_pay';
    public const METHOD_HSBC                          = 'hsbc';
    public const METHOD_IDEAL                         = 'ideal';
    public const METHOD_INSTANT_PAYMENT               = 'instant_payment';
    public const METHOD_IVY                           = 'ivy';
    public const METHOD_MOBILE_PAY                    = 'mobile_pay';
    public const METHOD_OPENBANK_PAY_BNPL             = 'openbank_pay_bnpl';
    public const METHOD_OPENBANK_PAY_BNPL_DE          = 'openbank_pay_bnpl_de';
    public const METHOD_OPENBANK_PAY_FOUR_ES          = 'openbank_pay_four_es';
    public const METHOD_OPENBANK_PAY_INSTALLMENT      = 'openbank_pay_installment';
    public const METHOD_OPENBANK_PAY_INSTALLMENT_DE   = 'openbank_pay_installment_de';
    public const METHOD_OPENBANK_PAY_LENDING_DE       = 'openbank_pay_lending_de';
    public const METHOD_OPENBANK_PAY_LENDING_ES       = 'openbank_pay_lending_es';
    public const METHOD_OPENBANK_PAY_SLICE_THREE      = 'openbank_pay_slice_three';
    public const METHOD_OPENBANK_PAY_SLICE_THREE_DE   = 'openbank_pay_slice_three_de';
    public const METHOD_PAYEX_CREDIT_CARD             = 'payex_creditcard';
    public const METHOD_PAYEX_FAKTURA                 = 'payex_faktura';
    public const METHOD_PAYMILL_CREDIT_CARD           = 'paymill_creditcard';
    public const METHOD_PAYMILL_DIRECT_DEBIT          = 'paymill_directdebit';
    public const METHOD_PAYPAL                        = 'paypal';
    public const METHOD_PAY_BY_BANK                   = 'pay_by_bank';
    public const METHOD_PRZELEWY24                    = 'przelewy24';
    public const METHOD_RESURS_INSTALLMENT            = 'resurs_installment';
    public const METHOD_RESURS_INVOICE                = 'resurs_invoice';
    public const METHOD_SANTANDER_DE_CCP_INSTALLMENT  = 'santander_ccp_installment';
    public const METHOD_SANTANDER_DE_FACTORING        = 'santander_factoring_de';
    public const METHOD_SANTANDER_DE_INSTALLMENT      = 'santander_installment';
    public const METHOD_SANTANDER_DE_INVOICE          = 'santander_invoice_de';
    public const METHOD_SANTANDER_DK_INSTALLMENT      = 'santander_installment_dk';
    public const METHOD_SANTANDER_FI_INSTALLMENT      = 'santander_installment_fi';
    public const METHOD_SANTANDER_INSTALLMENT_AT      = 'santander_installment_at';
    public const METHOD_SANTANDER_INSTALLMENT_BE      = 'santander_installment_be';
    public const METHOD_SANTANDER_INSTALLMENT_UK      = 'santander_installment_uk';
    public const METHOD_SANTANDER_INSTANT_AT          = 'santander_instant_at';
    public const METHOD_SANTANDER_INVOICE_AT          = 'santander_invoice_at';
    public const METHOD_SANTANDER_NL_INSTALLMENT      = 'santander_installment_nl';
    public const METHOD_SANTANDER_NO_INSTALLMENT      = 'santander_installment_no';
    public const METHOD_SANTANDER_NO_INVOICE          = 'santander_invoice_no';
    public const METHOD_SANTANDER_SE_INSTALLMENT      = 'santander_installment_se';
    public const METHOD_SOFORT                        = 'sofort';
    public const METHOD_SWEDBANK_CREDIT_CARD          = 'swedbank_creditcard';
    public const METHOD_SWEDBANK_INVOICE              = 'swedbank_invoice';
    public const METHOD_SWISH                         = 'swish';
    public const METHOD_TRUSTLY                       = 'trustly';
    public const METHOD_TWINT                         = 'twint';
    public const METHOD_VIPPS                         = 'vipps';
    public const METHOD_WERO                          = 'wero';

    public const METHOD_ALLIANZ_TRADE_B2B_BNPL = 'allianz_trade_b2b_bnpl';
    public const METHOD_BFS_B2B_BNPL           = 'bfs_b2b_bnpl';
    public const METHOD_PSA_B2B_BNPL           = 'psa_b2b_bnpl';

    /**
     * Whether payment method must be hidden when shipping address differs from billing one
     *
     * @param string $method
     *
     * @return bool
     */
    public static function shouldHideOnDifferentAddress(string $method): bool
    {
        return in_array($method, static::getShouldHideOnDifferentAddressMethods(), true);
    }

    /**
     * Whether payment method must be hidden after first unsuccessful payment attempt
     *
     * @param string $method
     *
     * @return bool
     */
    public static function shouldHideOnReject(string $method): bool
    {
        return in_array($method, static::getShouldHideOnRejectMethods(), true);
    }

    /**
     * Checks if payment method should be hidden for current device
     *
     * @param string      $method
     * @param null|string $userAgent
     *
     * @return bool
     *
     * @SuppressWarnings(PHPMD.Superglobals)
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function shouldHideOnCurrentDevice(string $method, ?string $userAgent = null): bool
    {
        if (!in_array($method, static::getShouldHideOnCurrentDeviceMethods(), true)) {
            return false;
        }

        if (!$userAgent) {
            $userAgent = $_SERVER["HTTP_USER_AGENT"] ?? '';
        }

        if ($method === static::METHOD_APPLE_PAY) {
            return !UserAgentHelper::supportsApplePay($userAgent);
        }

        if ($method === static::METHOD_GOOGLE_PAY) {
            return !UserAgentHelper::supportsGooglePay($userAgent);
        }

        return false;
    }

    /**
     * Returns the payment methods what should be hidden if billing and shipping addresses are different
     *
     * @return array
     */
    public static function getShouldHideOnDifferentAddressMethods(): array
    {
        return [
            static::METHOD_SANTANDER_DE_CCP_INSTALLMENT,
            static::METHOD_SANTANDER_DE_INSTALLMENT,
            static::METHOD_SANTANDER_DE_FACTORING,
            static::METHOD_SANTANDER_DE_INVOICE,
            static::METHOD_PAYEX_FAKTURA,
            static::METHOD_OPENBANK_PAY_BNPL,
            static::METHOD_OPENBANK_PAY_BNPL_DE,
            static::METHOD_OPENBANK_PAY_SLICE_THREE
        ];
    }

    /**
     * Returns payment methods what should be hidden after rejected payment
     *
     * @return array
     */
    public static function getShouldHideOnRejectMethods(): array
    {
        return [
            static::METHOD_SANTANDER_DE_FACTORING,
            static::METHOD_SANTANDER_DE_INVOICE,
            static::METHOD_ALLIANZ_TRADE_B2B_BNPL,
        ];
    }

    /**
     * Returns B2B payment methods
     *
     * @return array
     */
    public static function getB2bMethods(): array
    {
        return [
            static::METHOD_ALLIANZ_TRADE_B2B_BNPL,
            static::METHOD_PSA_B2B_BNPL,
            static::METHOD_BFS_B2B_BNPL,
            static::METHOD_BNPL,
        ];
    }

    /**
     * Returns the payment methods for the B2B business type.
     *
     * @return array
     */
    public static function getB2BBusinessTypeMethods(): array
    {
        return [
            static::METHOD_ALLIANZ_TRADE_B2B_BNPL,
            static::METHOD_PSA_B2B_BNPL,
            static::METHOD_BFS_B2B_BNPL,
        ];
    }

    /**
     * Returns whether the payment method is for the B2B business type.
     *
     * @param string $method
     *
     * @return bool
     */
    public static function isB2BBusinessTypeMethod(string $method): bool
    {
        return in_array($method, static::getB2BBusinessTypeMethods(), true);
    }

    /**
     * Returns whether the payment method is a B2B payment method.
     *
     * @param string $method
     *
     * @return bool
     */
    public static function isB2BMethod(string $method): bool
    {
        return in_array($method, static::getB2bMethods(), true);
    }

    /**
     * Returns (mixed) payment methods which can be used for B2B and B2C customers
     *
     * @return array
     */
    public static function getMixedMethods(): array
    {
        return [
            static::METHOD_APPLE_PAY,
            static::METHOD_GOOGLE_PAY,
            static::METHOD_PAYPAL,
            static::METHOD_CREDIT_CARD,
            static::METHOD_DIRECT_DEBIT,
            static::METHOD_BNPL,
        ];
    }

    /**
     * Returns payment methods that have a unique payment reference check
     *
     * @return array
     */
    public static function getUniqueReferenceMethods(): array
    {
        return [
            static::METHOD_PAYPAL,
            static::METHOD_HSBC,
            static::METHOD_BNPL,
        ];
    }

    /**
     * Returns payment methods which should be checked whether it is necessary to hide them for current device
     *
     * @return array
     */
    private static function getShouldHideOnCurrentDeviceMethods(): array
    {
        return [
            static::METHOD_APPLE_PAY,
            static::METHOD_GOOGLE_PAY,
        ];
    }
}
