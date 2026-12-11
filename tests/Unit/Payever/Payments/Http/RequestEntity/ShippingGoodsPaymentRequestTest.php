<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Tests\Unit\Payever\Core\Http\AbstractRequestEntityTestCase;

/**
 * Class ShippingGoodsPaymentRequestTest
 *
 * @see \Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest
 */
class ShippingGoodsPaymentRequestTest extends AbstractRequestEntityTestCase
{
    protected static $scheme = array(
        'reason' => 'reason',
        'amount' => 1.00,
        'reference' => 'INV-100',
        'shipping_details' => array(
            "shippingMethod" => "Flat rate"
        )
    );

    /** The request is snake_case; ShippingDetailsEntity keeps camelCase keys. */
    protected static $payload = array(
        'reason' => 'reason',
        'amount' => 1.00,
        'shipping_details' => array(
            'shippingMethod' => 'Flat rate',
        ),
        'reference' => 'INV-100',
    );

    public function getEntity()
    {
        return new ShippingGoodsPaymentRequest();
    }
}
