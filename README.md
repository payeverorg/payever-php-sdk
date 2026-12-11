# payever PHP SDK
[![Latest Stable Version](https://poser.pugx.org/payeverorg/payever-php-sdk/v/stable)](https://packagist.org/packages/payeverorg/payever-php-sdk)
[![Total Downloads](https://poser.pugx.org/payeverorg/payever-php-sdk/downloads)](https://packagist.org/packages/payeverorg/payever-php-sdk)
[![License](https://poser.pugx.org/payeverorg/payever-php-sdk/license)](https://packagist.org/packages/payeverorg/payever-php-sdk)

The payever PHP SDK enables seamless integration with the payever platform, providing access to its e-commerce & payment features. Designed for developers, this SDK simplifies interaction with payever APIs to create powerful applications and plugins.

This library follows semantic versioning. Read more on [semver.org][1].

## Troubleshooting 

If you faced an issue you can contact us via official support channel - support@getpayever.com

## Requirements

* [PHP 7.1.0 and later][2]
* PHP cURL and JSON extensions
* [psr/log](https://packagist.org/packages/psr/log) 1.1, 2.x or 3.x; it is not installed by the SDK,
  add it with `composer require psr/log` if your project does not have it yet

## Installation

You can use **Composer**

### Composer

The preferred method is via [composer][3]. Follow the
[installation instructions][4] if you do not already have
composer installed.

Once composer is installed, execute the following command in your project root to install this library:

```sh
composer require payeverorg/payever-php-sdk
```

## Documentation

Raw HTTP API docs can be found here - https://docs.payever.org/api/payments/v3

### Enums

There are several lists of fixed string values used inside API. For convenience they are represented as constants and grouped into classes.

* Core
    - [`ChannelSet`](lib/Payever/Core/Enum/ChannelSet.php) - list of available payever API channels
    - [`ChannelTypeSet`](lib/Payever/Core/Enum/ChannelTypeSet.php) - list of available payever API channel types
* Payments
    - [`PaymentMethod`](lib/Payever/Payments/Enum/PaymentMethod.php) - list of available payever payment methods
    - [`PaymentIssuer`](lib/Payever/Payments/Enum/PaymentIssuer.php) - providers of payment methods offered by more than one provider
    - [`Status`](lib/Payever/Payments/Enum/Status.php) - list of available payever payment statuses
    - [`Salutation`](lib/Payever/Payments/Enum/Salutation.php) - customer salutations
    - [`BusinessType`](lib/Payever/Payments/Enum/BusinessType.php) - business types returned by the payment settings
    - [`SubscriptionEnum`](lib/Payever/Payments/Enum/SubscriptionEnum.php) - subscription interval units, statuses and collection types
* Settlement reports
    - [`Format`](lib/Payever/Payments/Enum/Settlement/Format.php) - report formats
    - [`OperationType`](lib/Payever/Payments/Enum/Settlement/OperationType.php) - operation types for the report filter
    - [`SettlementStatus`](lib/Payever/Payments/Enum/Settlement/SettlementStatus.php) - settlement statuses for the report filter

### API Clients

HTTP API communication with payever happens through the API clients:

- [`PaymentsApiClient`](#paymentsapiclient) - create, retrieve and manage payments
- [`B2BApiClient`](lib/Payever/Payments/B2BApiClient.php) - company search, company credit and B2B payment actions
- [`POSApiClient`](lib/Payever/Payments/POSApiClient.php) - Point of Sale payments
- [`SubscriptionsApiClient`](lib/Payever/Payments/SubscriptionsApiClient.php) - payment subscriptions
- [`SettlementReportApiClient`](lib/Payever/Payments/SettlementReportApiClient.php) - settlement reports
- [`CommonApiClient`](lib/Payever/Core/CommonApiClient.php) - currencies and channel sets

All of them extend the abstract [`ApiClient`](lib/Payever/Core/ApiClient.php) and take a [connection](#connection)
as their only constructor argument.

#### Configuration

The connection requires a configuration object. In order to get the valid configuration object you need to have
valid API credentials:

- Client ID
- Client Secret
- Business UUID

Additionally, you need to tell which API channel you're using:

```php
use Payever\Sdk\Core\ClientConfiguration;
use Payever\Sdk\Core\Enum\ChannelSet;

$clientId = 'your-oauth2-client-id';
$clientSecret = 'your-oauth2-client-secret';
$businessUuid = '88888888-4444-4444-4444-121212121212';

$clientConfiguration = new ClientConfiguration();

$clientConfiguration
    ->setClientId($clientId)
    ->setClientSecret($clientSecret)
    ->setBusinessUuid($businessUuid)
    ->setChannelSet(ChannelSet::CHANNEL_MAGENTO)
    ->setApiMode(ClientConfiguration::API_MODE_LIVE)
;
```

#### Connection

A [`Connection`](lib/Payever/Core/Connection.php) holds the configuration, the OAuth tokens, the logger and the
HTTP transport. Create one per set of credentials and pass it to every API client you need:

```php
use Payever\Sdk\Core\CommonApiClient;
use Payever\Sdk\Core\Connection;
use Payever\Sdk\Payments\PaymentsApiClient;

$connection = new Connection($clientConfiguration, $tokenStorage, $logger, $sender);

$paymentsApiClient = new PaymentsApiClient($connection);
$commonApiClient = new CommonApiClient($connection);
```

All arguments except the configuration are optional:

- `$tokenStorage` - where the OAuth tokens are saved, see [token storage](#token-storage); `null` keeps them in memory
- `$logger` - a PSR-3 logger, see [logging](#logging); `null` logs nothing
- `$sender` - the HTTP transport, see [HTTP transport](#http-transport); `null` uses cURL

NOTE: All examples below assume you have a [`Connection`](lib/Payever/Core/Connection.php) instantiated inside
`$connection` variable.

#### Token storage

The connection gets OAuth tokens itself and renews them when they expire or when the API answers 403.
Without a token storage the tokens are kept in memory, so every PHP request obtains new ones.
To reuse them, implement [`TokenStorageInterface`](lib/Payever/Core/Base/TokenStorageInterface.php)
and pass it to the connection:

```php
use Payever\Sdk\Core\Base\TokenStorageInterface;
use Payever\Sdk\Core\Connection;

class OptionTokenStorage implements TokenStorageInterface
{
    public function load(): array
    {
        $tokenData = get_option('payever_oauth_tokens', []);

        return is_array($tokenData) ? $tokenData : [];
    }

    public function save(array $tokenData): void
    {
        update_option('payever_oauth_tokens', $tokenData);
    }
}

$connection = new Connection($clientConfiguration, new OptionTokenStorage());
```

`load()` runs on every token read: keep it cheap and always return the data saved last, without caching it in the object.
Connections sharing one token storage then share the tokens.

#### Logging

The connection logs to the PSR-3 logger passed as the third constructor argument, or set later with `setLogger()`;
without one it logs nothing:

```php
use Payever\Sdk\Core\Connection;

$connection = new Connection($clientConfiguration, $tokenStorage, $logger);
// or
$connection->setLogger($logger);
```

Every request and response is logged at `debug` level, with secrets masked.
A call that failed for good is logged once as `critical` (a 403 fixed by renewing the token is not logged).
Change the level for all clients of the connection with `setFailureLogLevel()`, or get a copy of one client
with another level, e.g. when a failure is expected:

```php
use Psr\Log\LogLevel;

$connection->setFailureLogLevel(LogLevel::ERROR);

$paymentsApiClient->withFailureLogLevel(LogLevel::NOTICE)->retrievePaymentRequest($paymentId);
```

The copy shares the tokens; the original client and the other clients keep their level.

#### HTTP transport

Requests are sent with [`CurlClient`](lib/Payever/Core/Http/Client/CurlClient.php) by default.
To use another HTTP client, implement [`HttpSenderInterface`](lib/Payever/Core/Base/HttpSenderInterface.php)
and pass it as the fourth constructor argument of the connection. A sender only sends the request:
it returns HTTP error statuses instead of throwing, and throws
[`TransportException`](lib/Payever/Core/Exception/TransportException.php) for errors of the HTTP client itself
(DNS, TLS, timeout). Encoding, decoding and logging stay in the SDK.

#### Errors

The SDK's own exceptions implement [`PayeverException`](lib/Payever/Core/Exception/PayeverException.php):

- [`ApiException`](lib/Payever/Core/Exception/ApiException.php) - the API answered with an error status;
  `getHttpCode()`, `getError()`, `getErrorDescription()`, `isClientError()`, `isServerError()`
- [`TransportException`](lib/Payever/Core/Exception/TransportException.php) - the request got no HTTP response
  (DNS, TLS, timeout, connection refused); it may or may not have reached payever
- [`ConfigurationException`](lib/Payever/Core/Exception/ConfigurationException.php) - the configuration is invalid or incomplete
- [`ValidationException`](lib/Payever/Core/Exception/ValidationException.php) - a request entity misses required fields
  when sent, or a request setter gets a value it can't convert (e.g. a non-numeric amount,
  or a list item that is not an array or object)
- [`FileException`](lib/Payever/Core/Exception/FileException.php) - a downloaded file can't be saved
- [`ActionNotAllowedException`](lib/Payever/Payments/Action/ActionNotAllowedException.php) - thrown by
  `ActionDecider` when `$throwException` is true and the action is not allowed for the payment

`ApiException` and `TransportException` extend
[`CommunicationException`](lib/Payever/Core/Exception/CommunicationException.php);
its `isRetryable()` tells whether sending the same request again may succeed.

Invalid arguments throw a plain `\InvalidArgumentException`, e.g. an empty payment id or other URL parameter,
an invalid token scope, or a pagination request for a non-JSON settlement report.

#### PaymentsApiClient

This API client is used in all payment-related interactions. 

##### Create payment and obtain redirect url

```php
use Payever\Sdk\Payments\Enum\PaymentMethod;
use Payever\Sdk\Payments\Enum\Salutation;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ChannelEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PurchaseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\UrlsEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\PaymentsApiClient;

$paymentsApiClient = new PaymentsApiClient($connection);

$channelEntity = new ChannelEntity();
$channelEntity->setName('api');

$purchaseEntity = new PurchaseEntity();
$purchaseEntity
    ->setAmount(500)
    ->setDeliveryFee(100)
    ->setCurrency('EUR');

$customerEntity = new CustomerEntity();
$customerEntity
    ->setType('person')
    ->setEmail('john.doe@example.com')
    ->setPhone('+450001122')
    ->setBirthdate('1990-01-01');

$cartItem = new CartItemEntity();
$cartItem
    ->setName('Product 1')
    ->setIdentifier('product-1')
    ->setSku('product-1')
    ->setUnitPrice(100)
    ->setTaxRate(19)
    ->setTotalAmount(400)
    ->setTotalTaxAmount(19)
    ->setQuantity(4)
    ->setDescription('product 1 description')
    ->setImageUrl('product-1.jpg')
    ->setProductUrl('product-1')
    ->setCategory('category');

$addressEntity = new CustomerAddressEntity();
$addressEntity
    ->setSalutation(Salutation::SALUTATION_MR)
    ->setFirstName('John')
    ->setLastName('Doe')
    ->setCity('Hamburg')
    ->setRegion('Region')
    ->setZip('10111')
    ->setStreet('Awesome street, 10')
    ->setCountry('DE')
    ->setOrganizationName('Company');

$urls = new UrlsEntity();
$urls
    ->setSuccess('https://your.domain/success?paymentId=--PAYMENT-ID--')
    ->setPending('https://your.domain/pending?paymentId=--PAYMENT-ID--')
    ->setFailure('https://your.domain/failure?paymentId=--PAYMENT-ID--')
    ->setCancel('https://your.domain/cancel')
    ->setNotification('https://your.domain/notification?paymentId=--PAYMENT-ID--');

$requestEntity = new CreatePaymentRequest();
$requestEntity
    ->setChannel($channelEntity)
    ->setReference('1001')
    ->setPaymentMethod(PaymentMethod::METHOD_SANTANDER_DE_INSTALLMENT)
    ->setClientIp('192.168.1.1')
    ->setPurchase($purchaseEntity)
    ->setCustomer($customerEntity)
    ->setCart([$cartItem])
    ->setBillingAddress($addressEntity)
    ->setUrls($urls);

try {
    $createPaymentRequest = $paymentsApiClient->createPaymentRequest($requestEntity);
    $createPaymentResponse = $createPaymentRequest->getResponseEntity();

    header(sprintf('Location: %s', $createPaymentResponse->getRedirectUrl()), true);
    exit;
} catch (\Exception $exception) {
    echo $exception->getMessage();
}

```

##### Retrieve payment details by id

```php
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;

$paymentId = '--PAYMENT-ID--';
$paymentsApiClient = new PaymentsApiClient($connection);

try {
    $response = $paymentsApiClient->retrievePaymentRequest($paymentId);
    /** @var PaymentResult $payment */
    $payment = $response->getResponseEntity()->getResult();
    $status = $payment->getStatus();
} catch(\Exception $exception) {
    echo $exception->getMessage();
}
```

##### Cancel the payment by id

```php
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\Action\ActionDecider;

$paymentId = '--PAYMENT-ID--';
$paymentsApiClient = new PaymentsApiClient($connection);
$actionDecider = new ActionDecider($paymentsApiClient);

try {
    if ($actionDecider->isActionAllowed($paymentId, ActionDecider::ACTION_CANCEL, false)) {
        $paymentsApiClient->cancelPaymentRequest($paymentId);
    }
} catch(\Exception $exception) {
    echo $exception->getMessage();
}
```

##### Trigger Santander shipping-goods payment action 

```php
use Payever\Sdk\Payments\PaymentsApiClient;
use Payever\Sdk\Payments\Action\ActionDecider;
use Payever\Sdk\Payments\Http\RequestEntity\ShippingGoodsPaymentRequest;

$paymentId = '--PAYMENT-ID--';
$paymentsApiClient = new PaymentsApiClient($connection);
$actionDecider = new ActionDecider($paymentsApiClient);

try {
    if ($actionDecider->isActionAllowed($paymentId, ActionDecider::ACTION_SHIPPING_GOODS, false)) {
        $shippingGoodsPaymentRequest = new ShippingGoodsPaymentRequest();
        $shippingGoodsPaymentRequest->setAmount(500)
            ->setDeliveryFee(100);

        $paymentsApiClient->shippingGoodsPaymentRequest($paymentId, $shippingGoodsPaymentRequest);
    }
} catch(\Exception $exception) {
    echo $exception->getMessage();
}
```

##### Get Company credit level

```php
use Payever\Sdk\Payments\B2BApiClient;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Sdk\Payments\Http\RequestEntity\B2B\CreditCompanyEntity;

$company = new CreditCompanyEntity();
$company->setExternalId('81981372');

$companyCreditRequest = new CompanyCreditRequest();
$companyCreditRequest->setCompany($company);

$b2bApiClient = new B2BApiClient($connection);
$result = $b2bApiClient->companyCreditRequest($companyCreditRequest);
```

## License

Please see the [license file][6] for more information.

[1]: http://semver.org
[2]: http://www.php.net/
[3]: https://getcomposer.org
[4]: https://getcomposer.org/doc/00-intro.md
[6]: LICENSE
