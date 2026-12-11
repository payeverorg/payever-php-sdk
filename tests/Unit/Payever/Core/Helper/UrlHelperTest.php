<?php

namespace Payever\Tests\Unit\Payever\Core\Helper;

use Payever\Sdk\Core\Helper\UrlHelper;
use PHPUnit\Framework\TestCase;

/**
 * Class UrlHelperTest
 *
 * @see \Payever\Sdk\Core\Helper\UrlHelper
 */
class UrlHelperTest extends TestCase
{
    /**
     * @dataProvider buildPathDataProvider
     *
     * @param string $format
     * @param array  $values
     * @param string $expected
     */
    public function testBuildPath($format, array $values, $expected)
    {
        $this->assertSame($expected, UrlHelper::buildPath($format, ...$values));
    }

    /**
     * @return array
     */
    public static function buildPathDataProvider()
    {
        return array(
            'no placeholders' => array('api/payment', array(), 'api/payment'),
            'plain id' => array('api/payment/{paymentId}', array('1f2e3d4c'), 'api/payment/1f2e3d4c'),
            'two values' => array(
                'api/shop/{businessUuid}/settings/{channel}',
                array('biz-uuid', 'shopware'),
                'api/shop/biz-uuid/settings/shopware',
            ),
            'placeholder in the middle' => array('api/payment/{variantId}/rates', array('v1'), 'api/payment/v1/rates'),
            'slash and dots stay in one segment' => array(
                'api/payment/{paymentId}',
                array('../../oauth'),
                'api/payment/..%2F..%2Foauth',
            ),
            'query and fragment' => array('api/payment/{paymentId}', array('id?x=1#y'), 'api/payment/id%3Fx%3D1%23y'),
            'percent' => array('api/payment/{paymentId}', array('100%'), 'api/payment/100%25'),
            'space and unicode' => array('api/payment/{paymentId}', array('a b ä'), 'api/payment/a%20b%20%C3%A4'),
            'query value' => array('x/{id}?token={token}', array('id', 'a+b/c='), 'x/id?token=a%2Bb%2Fc%3D'),
            'dots inside value are fine' => array('api/payment/{paymentId}', array('a..b'), 'api/payment/a..b'),
            'placeholder syntax in value is encoded' => array(
                'api/{a}/{b}',
                array('{b}', 'x'),
                'api/%7Bb%7D/x',
            ),
            'integer value' => array('api/payment/{paymentId}', array(123), 'api/payment/123'),
        );
    }

    /**
     * @dataProvider invalidValueDataProvider
     *
     * @param mixed  $value
     * @param string $message
     */
    public function testBuildPathRejectsInvalidValues($value, $message)
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        UrlHelper::buildPath('api/payment/{paymentId}/refund/{refundId}', 'abc', $value);
    }

    /**
     * @return array
     */
    public static function invalidValueDataProvider()
    {
        return array(
            'empty' => array('', 'URL parameter refundId must not be empty'),
            'null' => array(null, 'URL parameter refundId must not be empty'),
            'dot' => array('.', 'URL parameter refundId is invalid: "."'),
            'dot dot' => array('..', 'URL parameter refundId is invalid: ".."'),
            'array' => array(array('x'), 'URL parameter refundId must be a string'),
        );
    }

    /**
     * @dataProvider valueCountDataProvider
     *
     * @param array  $values
     * @param string $message
     */
    public function testBuildPathRejectsWrongNumberOfValues(array $values, $message)
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        UrlHelper::buildPath('api/shop/{businessUuid}/settings/{channel}', ...$values);
    }

    /**
     * @return array
     */
    public static function valueCountDataProvider()
    {
        return array(
            'too few' => array(array('biz'), '"api/shop/{businessUuid}/settings/{channel}" expects 2 value(s), got 1'),
            'too many' => array(
                array('biz', 'shop', 'extra'),
                '"api/shop/{businessUuid}/settings/{channel}" expects 2 value(s), got 3',
            ),
        );
    }
}
