<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\ResponseEntity;

use Payever\Sdk\Payments\Http\MessageEntity\RiskPaymentProviderEntity;
use Payever\Sdk\Payments\Http\ResponseEntity\Result\RiskPaymentResult;
use Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse;
use PHPUnit\Framework\TestCase;

/**
 * The risk provider from the response is an entity, so plugins can read its script.
 *
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\RiskPaymentResponse
 * @see \Payever\Sdk\Payments\Http\ResponseEntity\Result\RiskPaymentResult::setProvider()
 */
class RiskPaymentResponseTest extends TestCase
{
    private const DATA = [
        'result' => [
            'risk_org_id' => 'org-1',
            'risk_session_id' => 'session-1',
            'provider' => [
                'name' => 'fraudnet',
                'script' => 'https://example.com/fp.js',
            ],
        ],
    ];

    public function testProviderIsLoadedAsEntity()
    {
        $result = (new RiskPaymentResponse(self::DATA))->getResult();

        $this->assertSame('org-1', $result->getRiskOrgId());
        $this->assertSame('session-1', $result->getRiskSessionId());
        $this->assertInstanceOf(RiskPaymentProviderEntity::class, $result->getProvider());
        $this->assertSame('fraudnet', $result->getProvider()->getName());
        $this->assertSame('https://example.com/fp.js', $result->getProvider()->getScript());
    }

    public function testProviderIsLoadedFromJsonObject()
    {
        $response = new RiskPaymentResponse(json_decode(json_encode(self::DATA)));

        $this->assertSame('https://example.com/fp.js', $response->getResult()->getProvider()->getScript());
    }

    public function testToArrayRoundTrips()
    {
        $this->assertSame(self::DATA['result'], (new RiskPaymentResponse(self::DATA))->getResult()->toArray());
    }

    public function testNullProviderGivesEmptyEntity()
    {
        $data = self::DATA;
        $data['result']['provider'] = null;
        $result = (new RiskPaymentResponse($data))->getResult();

        $this->assertInstanceOf(RiskPaymentProviderEntity::class, $result->getProvider());
        $this->assertSame([], $result->getProvider()->toArray());
        $this->assertArrayNotHasKey('provider', $result->toArray());
    }

    public function testProviderEntityIsKeptAsIs()
    {
        $provider = new RiskPaymentProviderEntity(['name' => 'fraudnet']);

        $result = (new RiskPaymentResult())->setProvider($provider);

        $this->assertSame($provider, $result->getProvider());
    }
}
