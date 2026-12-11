<?php

namespace Payever\Tests\Unit\Payever\Payments\Enum;

use Payever\Sdk\Payments\Enum\Status;
use PHPUnit\Framework\TestCase;

/**
 * Class StatusTest
 *
 * @see \Payever\Sdk\Payments\Enum\Status
 */
class StatusTest extends TestCase
{
    public function testEnum()
    {
        $this->assertSame(
            [
                'STATUS_NEW' => 'STATUS_NEW',
                'STATUS_IN_PROCESS' => 'STATUS_IN_PROCESS',
                'STATUS_ACCEPTED' => 'STATUS_ACCEPTED',
                'STATUS_PAID' => 'STATUS_PAID',
                'STATUS_DECLINED' => 'STATUS_DECLINED',
                'STATUS_REFUNDED' => 'STATUS_REFUNDED',
                'STATUS_FAILED' => 'STATUS_FAILED',
                'STATUS_CANCELLED' => 'STATUS_CANCELLED',
            ],
            Status::enum()
        );
    }

    public function testValueOf()
    {
        $this->assertSame('STATUS_PAID', Status::valueOf('STATUS_PAID'));
        $this->assertNull(Status::valueOf('STATUS_UNKNOWN'));
    }
}
