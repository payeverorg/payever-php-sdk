<?php

namespace Payever\Tests\Unit\Payever\Payments\Enum;

use Payever\Sdk\Payments\Enum\PaymentMethod;
use PHPUnit\Framework\TestCase;

/**
 * Class PaymentMethodTest
 *
 * @see \Payever\Sdk\Payments\Enum\PaymentMethod
 */
class PaymentMethodTest extends TestCase
{
    public function testEnumContainsOnlyPaymentMethods()
    {
        $enum = PaymentMethod::enum();

        $this->assertCount(60, $enum);
        $this->assertNotContains('/safari/i', $enum);
        $this->assertNull(PaymentMethod::constantNameByValue('/safari/i'));
    }

    /**
     * @return array Cases of [method, hidden on different address, hidden after reject].
     */
    public static function hideRuleProvider(): array
    {
        return [
            'santander installment' => ['santander_installment', true, false],
            'santander ccp installment' => ['santander_ccp_installment', true, false],
            'santander factoring' => ['santander_factoring_de', true, true],
            'santander invoice' => ['santander_invoice_de', true, true],
            'payex faktura' => ['payex_faktura', true, false],
            'openbank bnpl' => ['openbank_pay_bnpl', true, false],
            'openbank bnpl de' => ['openbank_pay_bnpl_de', true, false],
            'openbank slice three' => ['openbank_pay_slice_three', true, false],
            'allianz trade' => ['allianz_trade_b2b_bnpl', false, true],
            'paypal' => ['paypal', false, false],
            'unknown method' => ['unknown_method', false, false],
        ];
    }

    /**
     * @dataProvider hideRuleProvider
     */
    public function testHideRules(string $method, bool $hiddenOnDifferentAddress, bool $hiddenOnReject)
    {
        $this->assertSame($hiddenOnDifferentAddress, PaymentMethod::shouldHideOnDifferentAddress($method));
        $this->assertSame($hiddenOnReject, PaymentMethod::shouldHideOnReject($method));
    }

    /**
     * The provider above lists every method of both rules, so a method added to a rule needs a case there.
     */
    public function testHideRuleListsAreCovered()
    {
        $hiddenOnDifferentAddress = array_keys(array_filter(array_column(self::hideRuleProvider(), 1, 0)));
        $hiddenOnReject = array_keys(array_filter(array_column(self::hideRuleProvider(), 2, 0)));

        $this->assertEqualsCanonicalizing(
            $hiddenOnDifferentAddress,
            PaymentMethod::getShouldHideOnDifferentAddressMethods()
        );
        $this->assertEqualsCanonicalizing($hiddenOnReject, PaymentMethod::getShouldHideOnRejectMethods());
    }

    public function testShouldHideOnCurrentDeviceDelegatesToUserAgentSupport()
    {
        $safari = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 '
            . '(KHTML, like Gecko) Version/17.5 Safari/605.1.15';
        $chrome = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
            . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';

        $this->assertFalse(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_APPLE_PAY, $safari));
        $this->assertTrue(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_GOOGLE_PAY, $safari));
        $this->assertTrue(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_APPLE_PAY, $chrome));
        $this->assertFalse(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_GOOGLE_PAY, $chrome));
        $this->assertFalse(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_PAYPAL, $safari));
        $this->assertFalse(PaymentMethod::shouldHideOnCurrentDevice(PaymentMethod::METHOD_PAYPAL, $chrome));
    }
}
