<?php

namespace Payever\Tests\Unit\Payever\Payments\Enum;

use Payever\Sdk\Payments\Enum\Salutation;
use PHPUnit\Framework\TestCase;

/**
 * Class SalutationTest
 *
 * @see \Payever\Sdk\Payments\Enum\Salutation
 */
class SalutationTest extends TestCase
{
    public function testEnum()
    {
        $this->assertSame(
            [
                'SALUTATION_MR' => 'SALUTATION_MR',
                'SALUTATION_MS' => 'SALUTATION_MS',
            ],
            Salutation::enum()
        );
    }

    public function testValueOf()
    {
        $this->assertSame('SALUTATION_MS', Salutation::valueOf('SALUTATION_MS'));
        $this->assertNull(Salutation::valueOf('SALUTATION_MRS'));
    }
}
