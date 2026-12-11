<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Payments\Http\RequestEntity\InvoicePaymentRequest;
use PHPUnit\Framework\TestCase;

/**
 * Class RequestBuilderTest
 *
 * @see \Payever\Sdk\Core\Http\RequestBuilder
 */
class RequestBuilderTest extends TestCase
{
    const URL = 'https://some.domain.com/path/';

    public function testBuild()
    {
        $method = 'POST';
        $headerKey = 'Authorization';
        $headerValue = 'Bearer stub_token';

        $builder = new RequestBuilder();

        $builder->setUrl(static::URL)
            ->addHeader($headerKey, $headerValue)
            ->setMethod($method);

        $request = $builder->build();

        $this->assertEquals($method, $request->getMethod());
        $this->assertEquals(static::URL, $request->getUrl());
        $this->assertSame($headerValue, $request->getHeaders()[$headerKey]);
    }

    public function testBuiltRequestDoesNotChangeWhenBuilderIsReused()
    {
        $builder = RequestBuilder::post(static::URL)->addHeader('X-Step', 'first');

        $first = $builder->build();
        $builder->addHeader('X-Step', 'second')->setUrl(static::URL . 'other');
        $second = $builder->build();

        $this->assertNotSame($first, $second);
        $this->assertSame('first', $first->getHeaders()['X-Step']);
        $this->assertSame(static::URL, $first->getUrl());
        $this->assertSame('second', $second->getHeaders()['X-Step']);
        $this->assertSame(static::URL . 'other', $second->getUrl());
    }

    public function testBuildKeepsRequestEntity()
    {
        $entity = new InvoicePaymentRequest(['amount' => 10.0]);

        $request = RequestBuilder::post(static::URL)->setRequestEntity($entity)->build();

        $this->assertSame($entity, $request->getRequestEntity());
    }

    public function testHeaders()
    {
        $builder = (new RequestBuilder())->removeHeader('User-Agent');

        $builder->addHeader('key', 'value');
        $this->assertSame(['key' => 'value'], $builder->getHeaders());

        $builder->addHeader('key2', 'value2');
        $this->assertSame(['key' => 'value', 'key2' => 'value2'], $builder->build()->getHeaders());

        $builder->removeHeader('key2');
        $this->assertSame(['key' => 'value'], $builder->build()->getHeaders());
    }

    public function testSetContentTypeFormUrlencoded()
    {
        $builder = new RequestBuilder();
        $builder->setContentTypeFormUrlencoded();
        $this->assertEquals('application/x-www-form-urlencoded', $builder->build()->getHeaders()['Content-Type']);
    }

    public function testSetGetProtocolVersion()
    {
        $builder = new RequestBuilder();
        $this->assertSame(Request::HTTP_VERSION_1_1, $builder->build()->getProtocolVersion());

        $builder->setProtocolVersion(Request::HTTP_VERSION_1_0);
        $this->assertSame('1.0', $builder->build()->getProtocolVersion());
    }

    public function testSetProtocolVersionRejectsUnsupportedVersion()
    {
        $this->expectException(\InvalidArgumentException::class);

        (new RequestBuilder())->setProtocolVersion('3');
    }

    /**
     * @see \Payever\Sdk\Core\Http\RequestBuilder::get()
     */
    public function testGet()
    {
        $builder = RequestBuilder::get(static::URL);

        $this->assertEquals('GET', $builder->build()->getMethod());
        $this->assertEquals(static::URL, $builder->build()->getUrl());
    }

    /**
     * @see \Payever\Sdk\Core\Http\RequestBuilder::post()
     */
    public function testPost()
    {
        $builder = RequestBuilder::post(static::URL);

        $this->assertEquals('POST', $builder->build()->getMethod());
        $this->assertEquals(static::URL, $builder->build()->getUrl());
    }

    public function testPut()
    {
        $builder = RequestBuilder::put(static::URL);

        $this->assertEquals('PUT', $builder->build()->getMethod());
        $this->assertEquals(static::URL, $builder->build()->getUrl());
    }

    public function testPatch()
    {
        $builder = RequestBuilder::patch(static::URL);

        $this->assertEquals('PATCH', $builder->build()->getMethod());
        $this->assertEquals(static::URL, $builder->build()->getUrl());
    }

    public function testDelete()
    {
        $builder = RequestBuilder::delete(static::URL);

        $this->assertEquals('DELETE', $builder->build()->getMethod());
        $this->assertEquals(static::URL, $builder->build()->getUrl());
    }

    public static function methodProvider(): array
    {
        return [
            'GET' => ['GET', 'GET'],
            'POST' => ['POST', 'POST'],
            'PUT' => ['PUT', 'PUT'],
            'PATCH' => ['PATCH', 'PATCH'],
            'DELETE' => ['DELETE', 'DELETE'],
            'lower case' => ['delete', 'DELETE'],
        ];
    }

    /**
     * @dataProvider methodProvider
     *
     * @see \Payever\Sdk\Core\Http\RequestBuilder::setMethod()
     */
    public function testSetMethodIsPassedToRequest(string $method, string $expected)
    {
        $request = RequestBuilder::get(static::URL)->setMethod($method)->build();

        $this->assertSame($expected, $request->getMethod());
    }

    /**
     * @dataProvider methodProvider
     *
     * @see \Payever\Sdk\Core\Http\Request::setMethod()
     */
    public function testRequestSetMethod(string $method, string $expected)
    {
        $this->assertSame($expected, (new Request())->setMethod($method)->getMethod());
    }

    public static function unsupportedMethodProvider(): array
    {
        return [
            'builder setter' => [function () {
                (new RequestBuilder())->setMethod('FOO');
            }],
            'builder constructor' => [function () {
                new RequestBuilder(static::URL, 'FOO');
            }],
            'request setter' => [function () {
                (new Request())->setMethod('FOO');
            }],
        ];
    }

    /**
     * @dataProvider unsupportedMethodProvider
     */
    public function testUnsupportedMethodThrows(callable $setMethod)
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('HTTP method "FOO" is not supported, use one of: GET, POST, PUT, PATCH, DELETE');

        $setMethod();
    }
}
