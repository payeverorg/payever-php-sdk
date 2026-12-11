<?php

namespace Payever\Tests\Unit\Payever\Payments;

use Payever\Sdk\Core\Base\ConnectionInterface;
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Http\Request;
use Payever\Sdk\Core\Http\Response;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Shared mocks for API client tests. They capture the request and the token scope handed to the connection.
 */
abstract class AbstractApiClientTestCase extends TestCase
{
    /** @var ClientConfiguration&MockObject */
    protected $clientConfiguration;

    /** @var ConnectionInterface&MockObject */
    protected $connection;

    /** @var Request|null */
    protected $sentRequest;

    /** @var string|null */
    protected $sentScope;

    protected function setUp(): void
    {
        $this->sentRequest = null;
        $this->sentScope = null;

        $this->clientConfiguration = $this->getMockBuilder(ClientConfiguration::class)
            ->disableOriginalConstructor()
            ->getMock();

        $this->connection = $this->createMock(ConnectionInterface::class);
        $this->connection->method('getConfiguration')->willReturn($this->clientConfiguration);

        $capture = function ($request, $scope = null) {
            $this->sentRequest = $request;
            $this->sentScope = $scope;
        };
        $this->connection->method('send')->willReturnCallback(function ($request, $scope = null) use ($capture) {
            $capture($request, $scope);

            return $this->getMockBuilder(Response::class)->disableOriginalConstructor()->getMock();
        });
        $this->connection->method('fetch')->willReturnCallback(function ($request, $scope = null) use ($capture) {
            $capture($request, $scope);

            return 'raw-content';
        });
    }

    /**
     * Asserts that the request was handed to the connection with a token scope.
     *
     * @param string      $method
     * @param string      $urlSuffix
     * @param string|null $scope Expected scope. Null checks only that there is one.
     */
    protected function assertSentRequest($method, $urlSuffix, $scope = null)
    {
        $this->assertInstanceOf(Request::class, $this->sentRequest);
        $this->assertEquals($method, $this->sentRequest->getMethod());
        $this->assertStringEndsWith($urlSuffix, $this->sentRequest->getUrl());
        $this->assertNotNull($this->sentScope, 'authorized endpoints are sent with a token scope');
        if ($scope !== null) {
            $this->assertSame($scope, $this->sentScope);
        }
    }
}
