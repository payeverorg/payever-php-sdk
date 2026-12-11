<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Exception\ValidationException;
use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Enum\Status;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\SearchCompanyEntity;
use Payever\Sdk\Payments\Http\RequestEntity\AuthorizePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CancelItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CancelPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CompanySearchRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ClaimUploadPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\CreateSettlementReportRequest;
use Payever\Sdk\Payments\Http\RequestEntity\EditPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\InvoicePaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ListPaymentsRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundItemsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\RefundPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;
use Payever\Sdk\Payments\Http\RequestEntity\UpdateReferenceRequest;
use PHPUnit\Framework\TestCase;

/**
 * The custom isValid() rules of request entities, beyond the required fields checked by
 * AbstractRequestEntityTestCase. Each rule has a valid and an invalid case. Item requests
 * reject the whole request when any item is invalid.
 *
 * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
 */
class RequestEntityValidationTest extends TestCase
{
    /**
     * @dataProvider validationDataProvider
     *
     * @param callable $factory Returns the entity to check.
     * @param bool     $valid
     */
    public function testIsValid(callable $factory, bool $valid)
    {
        /** @var MessageEntity $entity */
        $entity = $factory();

        $this->assertSame($valid, $entity->isValid());
    }

    /**
     * Typed fields reject a wrong value when it is set, so these entities can't be built.
     *
     * @dataProvider invalidTypeDataProvider
     *
     * @param callable $factory Builds the entity.
     */
    public function testInvalidTypeThrowsWhenSet(callable $factory)
    {
        $this->expectException(ValidationException::class);

        $factory();
    }

    /**
     * @return array
     */
    public static function validationDataProvider(): array
    {
        $claimUpload = function (array $override = []) {
            return new ClaimUploadPaymentRequest($override + [
                'fileName' => 'invoice.pdf',
                'mimeType' => 'application/pdf',
                'documentType' => 'INVOICE',
                'base64Content' => base64_encode('%PDF-1.4'),
            ]);
        };
        $item = function ($price) {
            return (new PaymentItemEntity())->setIdentifier('sku-1')->setName('Item')->setPrice($price)->setQuantity(1);
        };
        $itemsRequired = [
            'shipping goods' => false,
            'cancel items' => true,
            'refund items' => true,
        ];

        $cases = [];
        foreach (
            [
                'cancel' => CancelPaymentRequest::class,
                'refund' => RefundPaymentRequest::class,
                'invoice' => InvoicePaymentRequest::class,
                'edit' => EditPaymentRequest::class,
                'shipping goods' => ShippingGoodsPaymentRequest::class,
            ] as $name => $class
        ) {
            $cases[$name . ': no amount'] = [function () use ($class) {
                return new $class();
            }, true];
            $cases[$name . ': numeric amount'] = [function () use ($class) {
                return new $class(['amount' => '10.50']);
            }, true];
            $cases[$name . ': zero amount'] = [function () use ($class) {
                return new $class(['amount' => 0]);
            }, true];
        }

        foreach (
            [
                'shipping goods' => ShippingGoodsPaymentRequest::class,
                'cancel items' => CancelItemsPaymentRequest::class,
                'refund items' => RefundItemsPaymentRequest::class,
            ] as $name => $class
        ) {
            $cases[$name . ': valid item'] = [function () use ($class, $item) {
                return (new $class())->setPaymentItems([$item(10.5)]);
            }, true];
            $cases[$name . ': item without identifier'] = [function () use ($class) {
                return (new $class())->setPaymentItems([['name' => 'Item', 'quantity' => 1]]);
            }, false];
            $cases[$name . ': item without quantity'] = [function () use ($class) {
                return (new $class())->setPaymentItems([['identifier' => 'sku-1']]);
            }, false];
            $cases[$name . ': no items'] = [function () use ($class) {
                return (new $class())->setPaymentItems([]);
            }, !$itemsRequired[$name]];
            $cases[$name . ': no items, only delivery fee'] = [function () use ($class) {
                return (new $class())->setPaymentItems([])->setDeliveryFee(4.9);
            }, true];
            $cases[$name . ': no items, zero delivery fee'] = [function () use ($class) {
                return (new $class())->setPaymentItems([])->setDeliveryFee(0);
            }, !$itemsRequired[$name]];
        }

        return $cases + [
            'company search: by name' => [function () {
                return new CompanySearchRequest(['company' => ['name' => 'payever GmbH']]);
            }, true],
            'company search: by ID' => [function () {
                return new CompanySearchRequest(['company' => ['custom' => ['type' => 'vat', 'value' => 'DE123']]]);
            }, true],
            'company search: no name and no ID' => [function () {
                return (new CompanySearchRequest())->setCompany(new SearchCompanyEntity());
            }, false],
            'company search: ID without value' => [function () {
                return new CompanySearchRequest(['company' => ['custom' => ['type' => 'vat']]]);
            }, false],
            'update reference: string' => [function () {
                return new UpdateReferenceRequest(['reference' => 'order-100']);
            }, true],
            'update reference: missing' => [function () {
                return new UpdateReferenceRequest();
            }, false],
            'update reference: empty' => [function () {
                return new UpdateReferenceRequest(['reference' => '']);
            }, false],
            'update reference: int is cast to string' => [function () {
                return new UpdateReferenceRequest(['reference' => 100]);
            }, true],
            'authorize: invoice date string is converted' => [function () {
                return (new AuthorizePaymentRequest())->setInvoiceDate('2026-12-03');
            }, true],
            'list payments: known state and int limit' => [function () {
                return new ListPaymentsRequest(['state' => Status::STATUS_PAID, 'limit' => 10]);
            }, true],
            'list payments: unknown state' => [function () {
                return new ListPaymentsRequest(['state' => 'STATUS_UNKNOWN']);
            }, false],
            'list payments: numeric string limit is cast to int' => [function () {
                return new ListPaymentsRequest(['limit' => '10']);
            }, true],
            'claim upload: complete' => [function () use ($claimUpload) {
                return $claimUpload();
            }, true],
            'claim upload: empty file name' => [function () use ($claimUpload) {
                return $claimUpload(['fileName' => '']);
            }, false],
            'settlement report: known format' => [function () {
                return new CreateSettlementReportRequest(['filter' => ['currency' => 'EUR'], 'format' => Format::CSV]);
            }, true],
            'settlement report: unknown format' => [function () {
                return new CreateSettlementReportRequest(['filter' => ['currency' => 'EUR'], 'format' => 'doc']);
            }, false],
        ];
    }

    /**
     * @return array
     */
    public static function invalidTypeDataProvider(): array
    {
        $item = function ($price) {
            return (new PaymentItemEntity())->setIdentifier('sku-1')->setName('Item')->setPrice($price)->setQuantity(1);
        };

        $cases = [];
        foreach (
            [
                'cancel' => CancelPaymentRequest::class,
                'refund' => RefundPaymentRequest::class,
                'invoice' => InvoicePaymentRequest::class,
                'edit' => EditPaymentRequest::class,
                'shipping goods' => ShippingGoodsPaymentRequest::class,
            ] as $name => $class
        ) {
            $cases[$name . ': non-numeric amount'] = [function () use ($class) {
                return new $class(['amount' => 'ten']);
            }];
            $cases[$name . ': empty amount'] = [function () use ($class) {
                return new $class(['amount' => '']);
            }];
        }

        foreach (
            [
                'shipping goods' => ShippingGoodsPaymentRequest::class,
                'cancel items' => CancelItemsPaymentRequest::class,
                'refund items' => RefundItemsPaymentRequest::class,
            ] as $name => $class
        ) {
            $cases[$name . ': invalid item'] = [function () use ($class, $item) {
                return (new $class())->setPaymentItems([$item(10.5), $item('ten')]);
            }];
        }

        return $cases + [
            'update reference: array' => [function () {
                return new UpdateReferenceRequest(['reference' => ['order-100']]);
            }],
            'list payments: limit is not a number' => [function () {
                return new ListPaymentsRequest(['limit' => 'ten']);
            }],
            'claim upload: mime type is an array' => [function () {
                return new ClaimUploadPaymentRequest(['mimeType' => ['application/pdf']]);
            }],
            'claim upload: content is not base64' => [function () {
                return new ClaimUploadPaymentRequest(['base64Content' => 'not base64!']);
            }],
        ];
    }
}
