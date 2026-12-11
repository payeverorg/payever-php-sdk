<?php

namespace Payever\Tests\Unit\Payever\Payments\Http;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Http\MessageEntity\CallEntity;
use Payever\Sdk\Core\Http\MessageEntity\ChannelSetEntity;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PaymentDataEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionDetailsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentDetailsEntity;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;
use PHPUnit\Framework\TestCase;

/**
 * Date setters accept a DateTime instance, a date string or an empty value.
 */
class DateSettersTest extends TestCase
{
    /**
     * @return array
     */
    public static function dateFieldProvider()
    {
        return array(
            'ListPaymentsRequest date' => array(ListPaymentsRequest::class, 'Date'),
            'ShippingOptionDetailsEntity timeslot' => array(ShippingOptionDetailsEntity::class, 'Timeslot'),
            'PaymentDetailsEntity personalDateOfBirth' => array(PaymentDetailsEntity::class, 'PersonalDateOfBirth'),
            'PaymentDetailsEntity birthday' => array(PaymentDetailsEntity::class, 'Birthday'),
            'AuthorizePaymentRequest invoiceDate' => array(AuthorizePaymentRequest::class, 'InvoiceDate'),
            'PaymentDataEntity birthdate' => array(PaymentDataEntity::class, 'Birthdate'),
            'CustomerEntity birthdate' => array(CustomerEntity::class, 'Birthdate'),
            'CreatePaymentRequest expiresAt' => array(CreatePaymentRequest::class, 'ExpiresAt'),
            'PaymentResult createdAt' => array(PaymentResult::class, 'CreatedAt'),
            'PaymentResult updatedAt' => array(PaymentResult::class, 'UpdatedAt'),
            'CallEntity createdAt' => array(CallEntity::class, 'CreatedAt'),
            'ChannelSetEntity createdAt' => array(ChannelSetEntity::class, 'CreatedAt'),
            'ChannelSetEntity updatedAt' => array(ChannelSetEntity::class, 'UpdatedAt'),
        );
    }

    /**
     * @dataProvider dateFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testDateTimeInstanceIsKept($class, $field)
    {
        $date = new \DateTime('2024-03-15 10:00:00');
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}($date);

        $this->assertSame($date, $entity->{'get' . $field}());
    }

    /**
     * @dataProvider dateFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testStringIsConvertedToDateTime($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}('2024-03-15');

        $this->assertInstanceOf(\DateTime::class, $entity->{'get' . $field}());
        $this->assertSame('2024-03-15', $entity->{'get' . $field}()->format('Y-m-d'));
    }

    /**
     * @dataProvider dateFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testEmptyValueClearsDate($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(null);

        $this->assertNull($entity->{'get' . $field}());

        $entity->{'set' . $field}('2024-03-15');
        $entity->{'set' . $field}('');

        $this->assertNull($entity->{'get' . $field}());

        $entity->{'set' . $field}('2024-03-15');
        $entity->{'set' . $field}(null);

        $this->assertNull($entity->{'get' . $field}());
    }

    /**
     * @dataProvider dateFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testImmutableIsConvertedToDateTime($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(new \DateTimeImmutable('2024-03-15 10:00:00'));

        $this->assertInstanceOf(\DateTime::class, $entity->{'get' . $field}());
        $this->assertSame('2024-03-15 10:00:00', $entity->{'get' . $field}()->format('Y-m-d H:i:s'));
    }

    /**
     * @dataProvider dateFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testInvalidStringClearsDateOrThrowsInRequest($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}('2024-03-15');
        if (is_subclass_of($class, RequestEntity::class)) {
            $this->expectException(\Payever\Sdk\Core\Exception\ValidationException::class);
        }
        $entity->{'set' . $field}('not a date');

        $this->assertNull($entity->{'get' . $field}());
    }

    /**
     * A loaded entity passed to the setter of another entity is copied, so its date setters receive a DateTime.
     */
    public function testLoadedEntityCanBeSetAgain()
    {
        $source = new PaymentResult(array(
            'channel_set' => array('id' => 'cs', 'created_at' => '2024-03-15T10:00:00+00:00'),
        ));
        $response = new PaymentResponse(array(
            'call' => array('id' => 'c1', 'created_at' => '2024-03-15T10:00:00+00:00'),
        ));

        $result = (new PaymentResult())->setChannelSet($source->getChannelSet());
        $copy = new PaymentResponse();
        $copy->setCall($response->getCall());

        $this->assertSame('2024-03-15', $result->getChannelSet()->getCreatedAt()->format('Y-m-d'));
        $this->assertSame('2024-03-15', $copy->getCall()->getCreatedAt()->format('Y-m-d'));
    }
}
