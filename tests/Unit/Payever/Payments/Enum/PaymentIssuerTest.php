<?php

namespace Payever\Tests\Unit\Payever\Payments\Enum;

use Payever\Sdk\Payments\Enum\PaymentIssuer;
use PHPUnit\Framework\TestCase;

/**
 * @see \Payever\Sdk\Payments\Enum\PaymentIssuer
 */
class PaymentIssuerTest extends TestCase
{
    public function testEnum()
    {
        $this->assertSame(
            [
                'ISSUER_EDENRED' => 'edenred',
                'ISSUER_MONIZZE' => 'monizze',
                'ISSUER_PPRO' => 'ppro',
                'ISSUER_SODEXO' => 'sodexo',
                'ISSUER_STRIPE' => 'stripe',
                'ISSUER_SWEDBANK' => 'swedbank',
                'ISSUER_VERIFONE' => 'verifone',
            ],
            PaymentIssuer::enum()
        );
    }

    public function testConstantNameByValue()
    {
        $this->assertSame('ISSUER_STRIPE', PaymentIssuer::constantNameByValue('stripe'));
        $this->assertNull(PaymentIssuer::constantNameByValue('unknown'));
    }
}
