<?php

namespace Payever\Tests\Unit\Payever\Core\Enum;

use Payever\Sdk\Core\Enum\ChannelSet;
use PHPUnit\Framework\TestCase;

/**
 * Class ChannelSetTest
 *
 * @see \Payever\Sdk\Core\Enum\ChannelSet
 */
class ChannelSetTest extends TestCase
{
    /**
     * @return array
     */
    public static function channelProvider(): array
    {
        return [
            'magento' => ['CHANNEL_MAGENTO', 'magento'],
            'other shop system' => ['CHANNEL_OTHER_SHOPSYSTEM', 'other_shopsystem'],
            'shopware' => ['CHANNEL_SHOPWARE', 'shopware'],
            'woocommerce' => ['CHANNEL_WOOCOMMERCE', 'woo_commerce'],
        ];
    }

    /**
     * @dataProvider channelProvider
     */
    public function testLookups(string $name, string $value)
    {
        $this->assertSame($value, ChannelSet::enum()[$name]);
        $this->assertSame($value, ChannelSet::valueOf($name));
        $this->assertSame($name, ChannelSet::constantNameByValue($value));
    }

    public function testUnknownLookupsReturnNull()
    {
        $this->assertNull(ChannelSet::valueOf('CHANNEL_UNKNOWN'));
        $this->assertNull(ChannelSet::constantNameByValue('unknown-value'));
    }

    /**
     * constantNameByValue() returns the first match, so a value used twice could not be found by name.
     */
    public function testValuesAreUnique()
    {
        $this->assertSame(array_values(array_unique(ChannelSet::enum())), array_values(ChannelSet::enum()));
    }
}
