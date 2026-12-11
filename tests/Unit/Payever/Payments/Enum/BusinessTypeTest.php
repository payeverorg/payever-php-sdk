<?php

namespace Payever\Tests\Unit\Payever\Payments\Enum;

use Payever\Sdk\Payments\Enum\BusinessType;
use PHPUnit\Framework\TestCase;

/**
 * Class BusinessTypeTest
 *
 * @see \Payever\Sdk\Payments\Enum\BusinessType
 */
class BusinessTypeTest extends TestCase
{
    public function testEnum()
    {
        $this->assertSame(['B2B' => 'b2b', 'B2C' => 'b2c', 'MIXED' => 'mixed'], BusinessType::enum());
    }

    public function testLookups()
    {
        $this->assertSame('mixed', BusinessType::valueOf('MIXED'));
        $this->assertNull(BusinessType::valueOf('UNKNOWN'));
        $this->assertSame('B2C', BusinessType::constantNameByValue('b2c'));
        $this->assertNull(BusinessType::constantNameByValue('B2C'), 'values are matched exactly');
    }
}
