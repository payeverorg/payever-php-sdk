<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Helper
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Helper;

/**
 * Detects the operating system and browser from a user agent
 */
class UserAgentHelper
{
    private const IOS_REGEXP = '/(((iPhone([\d\W]+)|iPhone|iPad)(;|\s\d+;|\s\w+;|\s\d+\w+;)?(\s+)?(U;)?)(\s+)?(CPU|iOS)([^\);]+)?)/i'; //phpcs:ignore
    private const MACOS_REGEXP = '/Macintosh|Mac OS X/i';
    private const SAFARI_REGEXP = '/safari/i';
    private const NOT_SAFARI_REGEXP = '/Chrome|Chromium|CriOS|FxiOS|EdgiOS|Edg\/|OPR\/|OPiOS/i';
    private const CHROME_REGEXP = '/chrome/i';

    /**
     * Checks if the user agent belongs to iOS
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function isIos(string $userAgent): bool
    {
        return preg_match(self::IOS_REGEXP, $userAgent) === 1;
    }

    /**
     * Checks if the user agent belongs to macOS
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function isMacOs(string $userAgent): bool
    {
        return preg_match(self::MACOS_REGEXP, $userAgent) === 1;
    }

    /**
     * Checks if the user agent belongs to Safari. Other browsers that also send "Safari" are excluded.
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function isSafari(string $userAgent): bool
    {
        return preg_match(self::SAFARI_REGEXP, $userAgent) === 1
            && preg_match(self::NOT_SAFARI_REGEXP, $userAgent) !== 1;
    }

    /**
     * Checks if the user agent belongs to Chrome
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function isChrome(string $userAgent): bool
    {
        return preg_match(self::CHROME_REGEXP, $userAgent) === 1;
    }

    /**
     * Checks if the browser supports Apple Pay: Safari on iOS or macOS
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function supportsApplePay(string $userAgent): bool
    {
        return (self::isIos($userAgent) || self::isMacOs($userAgent)) && self::isSafari($userAgent);
    }

    /**
     * Checks if the browser supports Google Pay: Chrome on a non-Apple device
     *
     * @param string $userAgent
     *
     * @return bool
     */
    public static function supportsGooglePay(string $userAgent): bool
    {
        return !self::isIos($userAgent) && !self::isMacOs($userAgent) && self::isChrome($userAgent);
    }
}
