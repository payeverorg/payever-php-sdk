<?php

namespace Payever\Tests\Unit\Payever\Core;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\ApiClientInterface;
use Payever\Sdk\Core\Base\CommonApiClientInterface;
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Base\B2BApiClientInterface;
use Payever\Sdk\Payments\Base\PaymentsApiClientInterface;
use Payever\Sdk\Payments\Base\POSApiClientInterface;
use Payever\Sdk\Payments\Base\SettlementReportApiClientInterface;
use Payever\Sdk\Payments\Base\SubscriptionsApiClientInterface;
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\POSApiClient;
use Payever\Sdk\Payments\SettlementReportApiClient;
use Payever\Sdk\Payments\SubscriptionsApiClient;
use PHPUnit\Framework\TestCase;

/**
 * Checks that every API client interface matches its class. Each public method of the class
 * is declared in the interface with the same parameters, defaults and return type.
 * Otherwise, code typed to an interface loses methods or optional arguments that the class has.
 */
class ApiClientInterfaceSignatureTest extends TestCase
{
    /**
     * Public methods of the base client that are deliberately not part of ApiClientInterface.
     */
    private const NOT_IN_INTERFACE = [
        ApiClient::class => ['__construct', 'withFailureLogLevel'],
    ];

    public static function clientProvider(): array
    {
        return [
            'ApiClient' => [ApiClient::class, ApiClientInterface::class],
            'CommonApiClient' => [CommonApiClient::class, CommonApiClientInterface::class],
            'PaymentsApiClient' => [PaymentsApiClient::class, PaymentsApiClientInterface::class],
            'B2BApiClient' => [B2BApiClient::class, B2BApiClientInterface::class],
            'POSApiClient' => [POSApiClient::class, POSApiClientInterface::class],
            'SubscriptionsApiClient' => [SubscriptionsApiClient::class, SubscriptionsApiClientInterface::class],
            'SettlementReportApiClient' => [
                SettlementReportApiClient::class,
                SettlementReportApiClientInterface::class,
            ],
        ];
    }

    /**
     * @dataProvider clientProvider
     */
    public function testEveryPublicMethodIsDeclaredInInterface(string $class, string $interface)
    {
        $this->assertTrue(is_subclass_of($class, $interface), sprintf('%s must implement %s', $class, $interface));

        $excluded = self::NOT_IN_INTERFACE[$class] ?? [];
        foreach ((new \ReflectionClass($class))->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            // Methods inherited from ApiClient are checked against ApiClientInterface.
            if ($method->getDeclaringClass()->getName() !== $class || in_array($method->getName(), $excluded, true)) {
                continue;
            }

            $this->assertTrue(
                method_exists($interface, $method->getName()),
                sprintf('%s::%s() is public but missing from %s', $class, $method->getName(), $interface)
            );
        }
    }

    /**
     * @dataProvider clientProvider
     */
    public function testInterfaceSignaturesMatchClass(string $class, string $interface)
    {
        foreach ((new \ReflectionClass($interface))->getMethods() as $interfaceMethod) {
            $classMethod = new \ReflectionMethod($class, $interfaceMethod->getName());

            $this->assertSame(
                $this->describe($interfaceMethod),
                $this->describe($classMethod),
                sprintf('%s::%s() differs from %s', $class, $interfaceMethod->getName(), $interface)
            );
        }
    }

    public function testCheckFindsMismatchedDefault()
    {
        $interface = new \ReflectionMethod(SignatureFixtureInterface::class, 'run');
        $class = new \ReflectionMethod(SignatureFixture::class, 'run');

        $this->assertNotSame($this->describe($interface), $this->describe($class));
    }

    /**
     * Reduces a method to the parts its callers depend on.
     */
    private function describe(\ReflectionMethod $method): array
    {
        $parameters = [];
        foreach ($method->getParameters() as $parameter) {
            $parameters[] = [
                'name' => $parameter->getName(),
                'type' => $this->typeName($parameter->getType()),
                'optional' => $parameter->isOptional(),
                'default' => $parameter->isDefaultValueAvailable()
                    ? var_export($parameter->getDefaultValue(), true)
                    : null,
            ];
        }

        return [
            'parameters' => $parameters,
            'return' => $this->typeName($method->getReturnType()),
        ];
    }

    private function typeName(?\ReflectionType $type): ?string
    {
        if ($type === null) {
            return null;
        }

        return ($type->allowsNull() ? '?' : '') . $type->getName();
    }
}

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses
interface SignatureFixtureInterface
{
    public function run(string $value);
}

class SignatureFixture implements SignatureFixtureInterface
{
    public function run(string $value = '')
    {
    }
}
