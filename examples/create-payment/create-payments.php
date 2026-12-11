<?php

/**
 * Trigger a payment using a selected payment method.
 * See https://docs.payever.org/api/payments/v3/create-payment/create-payments
 */

use Payever\Sdk\Core\Enum\ChannelSet;
use Payever\Sdk\Payments\Enum\PaymentIssuer;
use Payever\Sdk\Payments\Enum\PaymentMethod;
use Payever\Sdk\Payments\Enum\Salutation;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\AttributesEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ChannelEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerAddressEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CustomerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\DimensionsEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\PurchaseEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\ShippingOptionEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\UrlsEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CreatePaymentRequest;
use Payever\Sdk\Payments\Http\ResponseEntity\CreatePaymentResponse;
use Payever\Sdk\Payments\PaymentsApiClient;

try {
    /* Initialize the payever API library. */
    require_once __DIR__ . '/../bootstrap.php';

    $paymentsApiClient = new PaymentsApiClient($connection);

    $channelEntity = new ChannelEntity();
    $channelEntity->setName(ChannelSet::CHANNEL_API);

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
        ->setImageUrl('https://local-site.dev/product-1.jpg')
        ->setProductUrl('https://local-site.dev/product-1')
        ->setCategory('category');

    // Add attributes
    $attributes = new AttributesEntity();
    $attributes->setWeight(10);

    $dimensions = new DimensionsEntity();
    $dimensions->setHeight(10);
    $dimensions->setWidth(10);
    $dimensions->setLength(10);

    if (!empty($dimensions->toArray())) {
        $attributes->setDimensions($dimensions);
    }

    if (!empty($attributes->toArray())) {
        $cartItem->setAttributes($attributes);
    }

    $addressEntity = new CustomerAddressEntity();
    $addressEntity
        ->setFirstName('Test')
        ->setLastName('Test')
        ->setCity('City')
        ->setRegion('Region')
        ->setZip('12345')
        ->setStreet('Street 1')
        ->setCountry('DE')
        ->setSalutation(Salutation::SALUTATION_MR)
        ->setOrganizationName('Company');

    $urls = new UrlsEntity();
    $urls
        ->setSuccess('https://your.domain/success?paymentId=--PAYMENT-ID--')
        ->setPending('https://your.domain/pending?paymentId=--PAYMENT-ID--')
        ->setFailure('https://your.domain/failure?paymentId=--PAYMENT-ID--')
        ->setCancel('https://your.domain/cancel')
        ->setNotification('https://your.domain/notification?paymentId=--PAYMENT-ID--');

    $shippingOptionEntity = new ShippingOptionEntity();
    $shippingOptionEntity
        ->setName('Shipping Carrier')
        ->setCarrier('carrier-id')
        ->setPrice(100)
        ->setTaxAmount(19)
        ->setTaxRate(19);

    $requestEntity = new CreatePaymentRequest();
    $requestEntity
        ->setChannel($channelEntity)
        ->setReference('reference-id')
        ->setPaymentMethod(PaymentMethod::METHOD_CREDIT_CARD)
        ->setPaymentIssuer(PaymentIssuer::ISSUER_VERIFONE)
        ->setClientIp('192.168.1.1')
        ->setPurchase($purchaseEntity)
        ->setCustomer($customerEntity)
        ->setCart([$cartItem])
        ->setBillingAddress($addressEntity)
        ->setShippingOption($shippingOptionEntity)
        ->setUrls($urls);

    /* Send create payment request. */
    $createPaymentResponse = $paymentsApiClient->createPaymentRequest($requestEntity);

    /** @var CreatePaymentResponse $createPaymentResponseEntity */
    $createPaymentResponseEntity = $createPaymentResponse->getResponseEntity();

    ResultPrinter::printText('API call result:');
    ResultPrinter::printText('Checkout link: ' . $createPaymentResponseEntity->getRedirectUrl());
} catch (\Exception $e) {
    ResultPrinter::printError('API call failed: ' . $e->getMessage());
}
