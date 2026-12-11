<?php

namespace Payever\Tests\Unit\Payever\Payments\Http;

use PHPUnit\Framework\TestCase;
use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Core\Http\ResponseEntity\ListChannelSetsResponse;
use Payever\Sdk\Core\Http\ResponseEntity\Result\ListChannelSetsResult;
use Payever\Sdk\Payments\Http\ResponseEntity\CompanySearchResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\CreatePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\GetTransactionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentOptionsWithVariantsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentRatesResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListPaymentsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\ListSubscriptionsResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\PaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\ListPaymentOptionsResult;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveApiCallResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrievePaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RetrieveSettlementReportResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubmitPaymentResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionHistoryResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\SubscriptionResponse;
use Payever\Sdk\Payments\Http\ResponseEntity\TermsPaymentResponse;

/**
 * Setters with custom logic return the entity, like the magic ones, so calls can be chained.
 */
class FluentSettersTest extends TestCase
{
    /**
     * @return array
     */
    public static function setterProvider()
    {
        $setters = array(
            ResponseEntity::class => array('setCall', 'setResult', 'setError', 'setErrorDescription'),
            CompanySearchResponse::class => array('setResult'),
            CreatePaymentResponse::class => array('setCall'),
            GetCurrenciesResponse::class => array('setResult'),
            GetTransactionResponse::class => array('setResult'),
            ListChannelSetsResponse::class => array('setResult'),
            ListChannelSetsResult::class => array('setChannelSets', 'setEnabled'),
            ListPaymentOptionsResponse::class => array('setCall', 'setResult'),
            ListPaymentOptionsResult::class => array(
                'setAcceptFee',
                'setShippingAddressAllowed',
                'setShippingAddressEquality',
            ),
            ListPaymentOptionsWithVariantsResponse::class => array('setCall', 'setResult'),
            ListPaymentRatesResponse::class => array('setResult'),
            ListPaymentsResponse::class => array('setCall', 'setResult'),
            ListSubscriptionsResponse::class => array('setResult'),
            PaymentCallResponse::class => array('setCall'),
            PaymentResponse::class => array('setCall', 'setResult'),
            RetrieveApiCallResponse::class => array('setCall'),
            RetrievePaymentResponse::class => array('setResult'),
            RetrieveSettlementReportResponse::class => array('setResult'),
            RiskPaymentResponse::class => array('setResult'),
            SubmitPaymentResponse::class => array('setResult'),
            SubscriptionHistoryResponse::class => array('setResult'),
            SubscriptionResponse::class => array('setCall', 'setResult'),
            TermsPaymentResponse::class => array('setResult'),
        );

        $cases = array();
        foreach ($setters as $class => $methods) {
            foreach ($methods as $method) {
                $cases[substr(strrchr($class, '\\'), 1) . '::' . $method] = array($class, $method);
            }
        }

        return $cases;
    }

    /**
     * @dataProvider setterProvider
     *
     * @param string $class
     * @param string $setter
     */
    public function testSetterReturnsEntity($class, $setter)
    {
        /** @var MessageEntity $entity */
        $entity = new $class();

        $this->assertSame($entity, $entity->{$setter}(array()));
    }
}
