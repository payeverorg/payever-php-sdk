<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use Payever\Sdk\Core\Http\Client\RequestEncoder;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Http\RequestEntity\InvoicePaymentRequest;
use PHPUnit\Framework\TestCase;

/**
 * Header names are matched case-insensitively, so each header is stored and sent once.
 *
 * @see \Payever\Sdk\Core\Http\Request
 * @see \Payever\Sdk\Core\Http\RequestBuilder
 */
class HeaderNameCaseTest extends TestCase
{
    private const URL = 'https://stub.local/path';

    /**
     * @return array
     */
    public static function headerHolderProvider(): array
    {
        return [
            'request' => [function () {
                return new Request();
            }],
            'request builder' => [function () {
                return RequestBuilder::post(self::URL)->removeHeader('User-Agent');
            }],
        ];
    }

    /**
     * @dataProvider headerHolderProvider
     */
    public function testAddHeaderReplacesHeaderOfAnyCase(callable $create)
    {
        $holder = $create()
            ->addHeader('x-trace', 'old')
            ->addHeader('X-Other', 'kept')
            ->addHeader('X-Trace', 'new');

        $this->assertSame(['X-Other' => 'kept', 'X-Trace' => 'new'], $this->requestOf($holder)->getHeaders());
    }

    /**
     * @dataProvider headerHolderProvider
     */
    public function testAddHeaderKeepsSameCaseReplacement(callable $create)
    {
        $holder = $create()
            ->addHeader('X-Trace', 'old')
            ->addHeader('X-Trace', 'new');

        $this->assertSame(['X-Trace' => 'new'], $this->requestOf($holder)->getHeaders());
    }

    /**
     * @dataProvider headerHolderProvider
     */
    public function testRemoveHeaderMatchesAnyCase(callable $create)
    {
        $holder = $create()->addHeader('content-type', 'application/json');

        $this->assertSame(['content-type' => 'application/json'], $this->requestOf($holder)->getHeaders());

        $holder->removeHeader('Content-Type');

        $this->assertSame([], $this->requestOf($holder)->getHeaders());
    }

    /**
     * @dataProvider headerHolderProvider
     */
    public function testNullValuedHeaderIsStored(callable $create)
    {
        $holder = $create()->addHeader('X-Empty');

        $this->assertSame(['X-Empty' => null], $this->requestOf($holder)->getHeaders());
    }

    /**
     * @return array
     */
    public static function contentTypeProvider(): array
    {
        return [
            'lowercase form, then json helper' => [
                function (RequestBuilder $builder) {
                    $builder->addHeader('content-type', 'application/x-www-form-urlencoded')->setContentTypeJson();
                },
                'application/json',
                '{"amount":1.5}',
            ],
            'json helper, then lowercase form' => [
                function (RequestBuilder $builder) {
                    $builder->setContentTypeJson()->addHeader('content-type', 'application/x-www-form-urlencoded');
                },
                'application/x-www-form-urlencoded',
                'amount=1.5',
            ],
            'lowercase json, then form helper' => [
                function (RequestBuilder $builder) {
                    $builder->addHeader('content-type', 'application/json')->setContentTypeFormUrlencoded();
                },
                'application/x-www-form-urlencoded',
                'amount=1.5',
            ],
        ];
    }

    /**
     * @dataProvider contentTypeProvider
     */
    public function testLastContentTypeIsTheOnlyOneSentAndEncodesTheBody(
        callable $configure,
        string $expectedType,
        string $expectedBody
    ) {
        $builder = RequestBuilder::post(self::URL)->setRequestEntity(new InvoicePaymentRequest(['amount' => 1.5]));
        $configure($builder);
        $request = $builder->build();

        $encoded = (new RequestEncoder())->encode($request);

        $this->assertSame([$expectedType], $this->valuesOf('Content-Type', $encoded->getHeaders()));
        $this->assertSame($expectedType, $request->getMediaType());
        $this->assertSame($expectedBody, $encoded->getBody());
    }

    public function testCallerUserAgentReplacesDefault()
    {
        $request = RequestBuilder::get(self::URL)->addHeader('User-Agent', 'shop/1.0')->build();

        $this->assertSame(['shop/1.0'], $this->valuesOf('User-Agent', $request->getHeaders()));
    }

    public function testDefaultUserAgentIsKeptWithoutCallerHeader()
    {
        $request = RequestBuilder::get(self::URL)->build();

        $values = $this->valuesOf('User-Agent', $request->getHeaders());
        $this->assertCount(1, $values);
        $this->assertStringStartsWith('payever PHP SDK v', $values[0]);
    }

    /**
     * @param string $name
     * @param array $headers
     *
     * @return array Values of every header with the name, in any letter case.
     */
    private function valuesOf(string $name, array $headers): array
    {
        $values = [];
        foreach ($headers as $headerName => $value) {
            if (strcasecmp((string) $headerName, $name) === 0) {
                $values[] = $value;
            }
        }

        return $values;
    }

    /**
     * Returns the request a header holder sends: the Request itself, or what the builder builds
     *
     * @param Request|RequestBuilder $holder
     *
     * @return Request
     */
    private function requestOf($holder): Request
    {
        return $holder instanceof RequestBuilder ? $holder->build() : $holder;
    }
}
