<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Validation\EntityValidator;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;
use Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest;
use PHPUnit\Framework\TestCase;

/**
 * Payment data is required for a submit request and is loaded as an entity from any input form.
 *
 * @see \Payever\Sdk\Payments\Http\RequestEntity\SubmitPaymentRequest
 */
class SubmitPaymentRequestTest extends TestCase
{
    private const PAYMENT_DATA = ['frontend_finish_url' => 'https://shop.example.com/finish'];

    public static function paymentDataProvider(): array
    {
        return [
            'entity' => [new PaymentDataEntity(self::PAYMENT_DATA)],
            'array' => [self::PAYMENT_DATA],
            'JSON object' => [json_decode(json_encode(self::PAYMENT_DATA))],
        ];
    }

    /**
     * @dataProvider paymentDataProvider
     */
    public function testPaymentDataIsSetAsEntity($paymentData)
    {
        $paymentDataEntity = (new SubmitPaymentRequest())->setPaymentData($paymentData)->getPaymentData();

        $this->assertInstanceOf(PaymentDataEntity::class, $paymentDataEntity);
        $this->assertSame('https://shop.example.com/finish', $paymentDataEntity->getFrontendFinishUrl());
    }

    public function testPaymentDataEntityIsKeptAsIs()
    {
        $paymentData = new PaymentDataEntity(self::PAYMENT_DATA);

        $this->assertSame($paymentData, (new SubmitPaymentRequest())->setPaymentData($paymentData)->getPaymentData());
    }

    public static function ignoredPaymentDataProvider(): array
    {
        return [
            'null' => [null],
            'empty array' => [[]],
            'empty string' => [''],
        ];
    }

    /**
     * @dataProvider ignoredPaymentDataProvider
     */
    public function testEmptyPaymentDataIsIgnored($paymentData)
    {
        $this->assertNull((new SubmitPaymentRequest())->setPaymentData($paymentData)->getPaymentData());
    }

    public function testJsonStringPaymentDataThrows()
    {
        $this->expectException(\Payever\Sdk\Core\Exception\ValidationException::class);

        (new SubmitPaymentRequest())->setPaymentData(json_encode(self::PAYMENT_DATA));
    }

    public function testMissingPaymentDataIsReported()
    {
        $request = new SubmitPaymentRequest();

        $this->assertContains('payment_data', EntityValidator::getMissingFields($request));
        $this->assertFalse($request->isValid());
    }

    public function testPaymentDataIsNotMissingWhenSet()
    {
        $request = (new SubmitPaymentRequest())->setPaymentData(self::PAYMENT_DATA);

        $this->assertNotContains('payment_data', EntityValidator::getMissingFields($request));
    }

    public function testPaymentDataIsLoadedFromJsonObject()
    {
        $request = new SubmitPaymentRequest(json_decode(json_encode(['payment_data' => self::PAYMENT_DATA])));

        $this->assertInstanceOf(PaymentDataEntity::class, $request->getPaymentData());
        $this->assertSame('https://shop.example.com/finish', $request->getPaymentData()->getFrontendFinishUrl());
    }
}
