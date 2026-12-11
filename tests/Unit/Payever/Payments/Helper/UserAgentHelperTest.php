<?php

namespace Payever\Tests\Unit\Payever\Payments\Helper;

use Payever\Sdk\Payments\Helper\UserAgentHelper;
use PHPUnit\Framework\TestCase;

/**
 * Class UserAgentHelperTest
 *
 * @see \Payever\Sdk\Payments\Helper\UserAgentHelper
 */
class UserAgentHelperTest extends TestCase
{
    /**
     * @dataProvider userAgentProvider
     *
     * @param string $userAgent
     * @param bool   $ios
     * @param bool   $macOs
     * @param bool   $safari
     * @param bool   $chrome
     */
    public function testDetection($userAgent, $ios, $macOs, $safari, $chrome)
    {
        $this->assertSame($ios, UserAgentHelper::isIos($userAgent));
        $this->assertSame($macOs, UserAgentHelper::isMacOs($userAgent));
        $this->assertSame($safari, UserAgentHelper::isSafari($userAgent));
        $this->assertSame($chrome, UserAgentHelper::isChrome($userAgent));
    }

    /**
     * iOS user agents also contain "like Mac OS X", so they match macOS too.
     *
     * @return array
     */
    public static function userAgentProvider()
    {
        return [
            'iPhone Safari' => [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1',
                true,
                true,
                true,
                false,
            ],
            'iPhone Chrome is not Safari' => [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) CriOS/126.0.6478.54 Mobile/15E148 Safari/604.1',
                true,
                true,
                false,
                false,
            ],
            'macOS Safari' => [
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) Version/17.5 Safari/605.1.15',
                false,
                true,
                true,
                false,
            ],
            'macOS Chrome' => [
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                false,
                true,
                false,
                true,
            ],
            'Windows Edge' => [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36 Edg/126.0.0.0',
                false,
                false,
                false,
                true,
            ],
            'Windows Firefox' => [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:127.0) Gecko/20100101 Firefox/127.0',
                false,
                false,
                false,
                false,
            ],
            'empty user agent' => ['', false, false, false, false],
        ];
    }

    /**
     * @dataProvider paymentSupportProvider
     *
     * @param string $userAgent
     * @param bool   $applePay
     * @param bool   $googlePay
     */
    public function testPaymentSupport($userAgent, $applePay, $googlePay)
    {
        $this->assertSame($applePay, UserAgentHelper::supportsApplePay($userAgent));
        $this->assertSame($googlePay, UserAgentHelper::supportsGooglePay($userAgent));
    }

    /**
     * @return array Cases of [user agent, Apple Pay supported, Google Pay supported].
     */
    public static function paymentSupportProvider(): array
    {
        return [
            'iPhone Safari' => [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1',
                true,
                false,
            ],
            'iPhone Chrome' => [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) CriOS/126.0.6478.153 Mobile/15E148 Safari/604.1',
                false,
                false,
            ],
            'iPad Safari' => [
                'Mozilla/5.0 (iPad; CPU OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1',
                true,
                false,
            ],
            'iPad Chrome' => [
                'Mozilla/5.0 (iPad; CPU OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) CriOS/126.0.6478.153 Mobile/15E148 Safari/604.1',
                false,
                false,
            ],
            'iPhone Firefox' => [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) FxiOS/127.0 Mobile/15E148 Safari/605.1.15',
                false,
                false,
            ],
            'macOS Safari' => [
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 '
                . '(KHTML, like Gecko) Version/17.5 Safari/605.1.15',
                true,
                false,
            ],
            'macOS Chrome' => [
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                false,
                false,
            ],
            'macOS Firefox' => [
                'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:127.0) '
                . 'Gecko/20100101 Firefox/127.0',
                false,
                false,
            ],
            'Windows Chrome' => [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                false,
                true,
            ],
            'Windows Firefox' => [
                'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:127.0) '
                . 'Gecko/20100101 Firefox/127.0',
                false,
                false,
            ],
            'Linux Chrome' => [
                'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
                false,
                true,
            ],
            'Android Chrome' => [
                'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 '
                . '(KHTML, like Gecko) Chrome/126.0.0.0 Mobile Safari/537.36',
                false,
                true,
            ],
            'Android Firefox' => [
                'Mozilla/5.0 (Android 14; Mobile; rv:127.0) '
                . 'Gecko/127.0 Firefox/127.0',
                false,
                false,
            ],
            'empty user agent' => [
                '',
                false,
                false,
            ],
        ];
    }
}
