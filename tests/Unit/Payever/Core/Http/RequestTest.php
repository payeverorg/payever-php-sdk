<?php

namespace Payever\Tests\Unit\Payever\Core\Http;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\Request;

/**
 * Class RequestTest
 *
 * @see \Payever\Sdk\Core\Http\Request
 */
class RequestTest extends TestCase
{
    /** @var Request */
    private $request;

    /**
     * @inheritDoc
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->request = new Request();
    }

    /**
     * @param string $key
     * @param mixed  $value
     *
     * @see \Payever\Sdk\Core\Http\Request::addHeader()
     * @see \Payever\Sdk\Core\Http\Request::removeHeader()
     * @see \Payever\Sdk\Core\Http\Request::getHeaders()
     *
     * @dataProvider keyValueDataProvider
     */
    public function testHeaders($key, $value)
    {
        $this->assertEmpty($this->request->getHeaders());

        $this->request->addHeader($key, $value);

        $this->assertEquals([$key => $value], $this->request->getHeaders());

        $this->request->removeHeader($key);

        $this->assertEmpty($this->request->getHeaders());
    }

    /**
     * @return array
     */
    public static function keyValueDataProvider()
    {
        return array(
            array('stub', 'stub_value'),
            array('Location', 'http://some.domain.com'),
            array('access_token', '2fjpkglmyeckg008oowckco4gscc4og4s0kogskk48k8o8wgscfjpkglmyeckg008oowckco4gscc4og4s0kogskk48k8o8wgsc'),
        );
    }

    /**
     * @see \Payever\Sdk\Core\Http\Request::getMethod()
     * @see \Payever\Sdk\Core\Http\Request::getMethods()
     * @see \Payever\Sdk\Core\Http\Request::setMethod()
     */
    public function testHttpMethod()
    {
        $this->assertSame(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], Request::getMethods());

        $this->assertEquals(Request::METHOD_GET, $this->request->getMethod());

        $this->request->setMethod(Request::METHOD_POST);

        $this->assertEquals(Request::METHOD_POST, $this->request->getMethod());

        $this->request->setMethod();

        $this->assertEquals(Request::METHOD_GET, $this->request->getMethod());
    }

    /**
     * @see \Payever\Sdk\Core\Http\Request::getUrl()
     * @see \Payever\Sdk\Core\Http\Request::setUrl()
     */
    public function testUrl()
    {
        $url = 'https://domain.com/some/path?ac=stub';

        $this->assertEmpty($this->request->getUrl());

        $this->request->setUrl($url);

        $this->assertEquals($url, $this->request->getUrl());
    }

    /**
     * @see \Payever\Sdk\Core\Http\Request::setRequestEntity()
     * @see \Payever\Sdk\Core\Http\Request::getRequestEntity()
     */
    public function testRequestEntity()
    {
        $this->assertInstanceOf(RequestEntity::class, $this->request->getRequestEntity());

        $reqEntity = $this->getMockBuilder(RequestEntity::class)->getMock();

        $this->request->setRequestEntity($reqEntity);

        $this->assertEquals($reqEntity, $this->request->getRequestEntity());
    }

    /**
     * @see \Payever\Sdk\Core\Http\Request::setResponseEntity()
     * @see \Payever\Sdk\Core\Http\Request::getResponseEntity()
     */
    public function testResponseEntity()
    {
        $this->assertInstanceOf(ResponseEntity::class, $this->request->getResponseEntity());

        $respEntity = $this->getMockBuilder(ResponseEntity::class)->getMock();

        $this->request->setResponseEntity($respEntity);

        $this->assertEquals($respEntity, $this->request->getResponseEntity());
    }

    /**
     * @see \Payever\Sdk\Core\Http\Request::validate()
     */
    public function testValidate()
    {
        $reqEntity = $this->getMockBuilder(RequestEntity::class)->getMock();
        $reqEntity->expects($this->any())->method('isValid')->willReturn(true);
        $this->request->setRequestEntity($reqEntity);

        $this->assertTrue($this->request->validate());
    }
}
