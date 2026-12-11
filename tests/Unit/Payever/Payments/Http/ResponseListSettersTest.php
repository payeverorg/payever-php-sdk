<?php

namespace Payever\Tests\Unit\Payever\Payments\Http;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Http\MessageEntity\ChannelSetEntity;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Core\Http\ResponseEntity\ListChannelSetsResponse;
use Payever\Sdk\Core\Http\ResponseEntity\Result\ListChannelSetsResult;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentOptionTranslationEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentOptionVariantEntity;
use Payever\Sdk\Payments\Http\MessageEntity\PaymentSettingsLanguagesEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\CartItemRetrieveEntity;
use Payever\Sdk\Payments\Http\MessageEntity\RetrieveSettlementReportResultEntity;
use Payever\Sdk\Payments\Http\MessageEntity\TermsPaymentFormFieldEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Call\CreatePaymentCall;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsWithVariantsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentRatesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentSettingsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentOptionsResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentOptionsVariantsResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentRatesResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\PaymentResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\SubscriptionResult;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\TermsPaymentResult;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveSettlementReportResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;

/**
 * Response list setters replace the list and give an empty one for a value that is not a list.
 */
class ResponseListSettersTest extends TestCase
{
    /**
     * @return array
     */
    public static function listFieldProvider()
    {
        return array(
            'GetCurrenciesResponse result' => array(GetCurrenciesResponse::class, 'Result'),
            'ListChannelSetsResponse result' => array(ListChannelSetsResponse::class, 'Result'),
            'ListChannelSetsResult channelSets' => array(ListChannelSetsResult::class, 'ChannelSets'),
            'ListPaymentOptionsResponse result' => array(ListPaymentOptionsResponse::class, 'Result'),
            'ListPaymentOptionsResult translations' => array(ListPaymentOptionsResult::class, 'Translations'),
            'ListPaymentOptionsVariantsResult variants' => array(ListPaymentOptionsVariantsResult::class, 'Variants'),
            'ListPaymentOptionsWithVariantsResponse result' => array(
                ListPaymentOptionsWithVariantsResponse::class,
                'Result',
            ),
            'ListPaymentRatesResponse result' => array(ListPaymentRatesResponse::class, 'Result'),
            'ListPaymentsResponse result' => array(ListPaymentsResponse::class, 'Result'),
            'RetrieveSettlementReportResponse result' => array(RetrieveSettlementReportResponse::class, 'Result'),
            'TermsPaymentResult form' => array(TermsPaymentResult::class, 'Form'),
            'CreatePaymentCall cart' => array(CreatePaymentCall::class, 'Cart'),
            'PaymentResult items' => array(PaymentResult::class, 'Items'),
            'PaymentSettingsResponse languages' => array(PaymentSettingsResponse::class, 'Languages'),
            'ListSubscriptionsResponse result' => array(ListSubscriptionsResponse::class, 'Result'),
            'SubscriptionHistoryResponse result' => array(SubscriptionHistoryResponse::class, 'Result'),
        );
    }

    /**
     * Setters that build their list with DataHelper::getEntityList().
     *
     * @return array
     */
    public static function entityListFieldProvider()
    {
        return array(
            'ListChannelSetsResponse result' => array(
                ListChannelSetsResponse::class,
                'Result',
                ListChannelSetsResult::class,
            ),
            'ListChannelSetsResult channelSets' => array(
                ListChannelSetsResult::class,
                'ChannelSets',
                ChannelSetEntity::class,
            ),
            'ListPaymentOptionsResponse result' => array(
                ListPaymentOptionsResponse::class,
                'Result',
                ListPaymentOptionsResult::class,
            ),
            'ListPaymentOptionsResult translations' => array(
                ListPaymentOptionsResult::class,
                'Translations',
                PaymentOptionTranslationEntity::class,
            ),
            'ListPaymentOptionsWithVariantsResponse result' => array(
                ListPaymentOptionsWithVariantsResponse::class,
                'Result',
                ListPaymentOptionsVariantsResult::class,
            ),
            'ListPaymentOptionsVariantsResult variants' => array(
                ListPaymentOptionsVariantsResult::class,
                'Variants',
                PaymentOptionVariantEntity::class,
            ),
            'ListPaymentRatesResponse result' => array(
                ListPaymentRatesResponse::class,
                'Result',
                ListPaymentRatesResult::class,
            ),
            'ListPaymentsResponse result' => array(ListPaymentsResponse::class, 'Result', PaymentResult::class),
            'ListSubscriptionsResponse result' => array(
                ListSubscriptionsResponse::class,
                'Result',
                SubscriptionResult::class,
            ),
            'RetrieveSettlementReportResponse result' => array(
                RetrieveSettlementReportResponse::class,
                'Result',
                RetrieveSettlementReportResultEntity::class,
            ),
            'SubscriptionHistoryResponse result' => array(
                SubscriptionHistoryResponse::class,
                'Result',
                PaymentResult::class,
            ),
            'TermsPaymentResult form' => array(TermsPaymentResult::class, 'Form', TermsPaymentFormFieldEntity::class),
            'CreatePaymentCall cart' => array(CreatePaymentCall::class, 'Cart', CartItemEntity::class),
            'PaymentResult items' => array(PaymentResult::class, 'Items', CartItemRetrieveEntity::class),
            'PaymentSettingsResponse languages' => array(
                PaymentSettingsResponse::class,
                'Languages',
                PaymentSettingsLanguagesEntity::class,
            ),
        );
    }

    /**
     * @return array
     */
    public static function jsonListFieldProvider()
    {
        return array(
            'CreatePaymentCall cart' => array(CreatePaymentCall::class, 'Cart', CartItemEntity::class),
            'PaymentResult items' => array(PaymentResult::class, 'Items', CartItemRetrieveEntity::class),
            'PaymentSettingsResponse languages' => array(
                PaymentSettingsResponse::class,
                'Languages',
                PaymentSettingsLanguagesEntity::class,
            ),
        );
    }

    /**
     * A decoded API list, i.e. a list of objects, replaces the list too.
     *
     * @dataProvider jsonListFieldProvider
     *
     * @param string $class
     * @param string $field
     * @param string $itemClass
     */
    public function testDecodedListReplacesList($class, $field, $itemClass)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(json_decode('[{"name":"first"},{"name":"second"}]'));
        $entity->{'set' . $field}(json_decode('[{"name":"third"}]'));

        $list = $entity->{'get' . $field}();
        $this->assertCount(1, $list);
        $this->assertInstanceOf($itemClass, $list[0]);
    }

    /**
     * @dataProvider listFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testNullGivesEmptyList($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array(array('code' => 'EUR')));

        $this->assertCount(1, $entity->{'get' . $field}());

        $entity->{'set' . $field}(null);

        $this->assertSame(array(), $entity->{'get' . $field}());
    }

    /**
     * @dataProvider listFieldProvider
     *
     * @param string $class
     * @param string $field
     */
    public function testSetterReplacesList($class, $field)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array(array('code' => 'EUR')));
        $entity->{'set' . $field}(array(array('code' => 'USD')));

        $this->assertCount(1, $entity->{'get' . $field}());
    }

    /**
     * Existing items are kept, items that cannot be an entity are skipped, decoded objects become entities
     * and a string gives an empty list.
     *
     * @dataProvider entityListFieldProvider
     *
     * @param string $class
     * @param string $field
     * @param string $itemClass
     */
    public function testEntityListItems($class, $field, $itemClass)
    {
        $item = new $itemClass();

        /** @var MessageEntity $entity */
        $entity = new $class();
        $entity->{'set' . $field}(array($item, null, 5, '', array('code' => 'EUR')));

        $list = $entity->{'get' . $field}();
        $this->assertCount(2, $list);
        $this->assertSame($item, $list[0]);
        $this->assertInstanceOf($itemClass, $list[1]);

        $entity->{'set' . $field}(json_decode('[{"code":"EUR"}]'));
        $this->assertCount(1, $entity->{'get' . $field}());
        $this->assertContainsOnlyInstancesOf($itemClass, $entity->{'get' . $field}());

        $entity->{'set' . $field}('[{"code":"EUR"}]');
        $this->assertSame(array(), $entity->{'get' . $field}());
    }
}
