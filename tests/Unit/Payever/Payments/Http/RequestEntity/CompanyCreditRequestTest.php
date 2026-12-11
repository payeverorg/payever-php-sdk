<?php

namespace Payever\Tests\Unit\Payever\Payments\Http\RequestEntity;

use Payever\Sdk\Payments\Http\RequestEntity\B2B\CreditCompanyEntity;
use Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest;
use Payever\Tests\Unit\Payever\Core\Http\AbstractRequestEntityTestCase;
use Payever\Tests\Unit\Payever\Payments\Http\RequestEntity\B2B\CreditCompanyEntityTest;

/**
 * Class CompanyCreditRequestTest
 *
 * @see \Payever\Sdk\Payments\Http\RequestEntity\CompanyCreditRequest
 */
class CompanyCreditRequestTest extends AbstractRequestEntityTestCase
{
    public static function getScheme()
    {
        return array(
            'company' => CreditCompanyEntityTest::getScheme(),
        );
    }

    public function getEntity()
    {
        return new CompanyCreditRequest();
    }

    public function testSetCompanyFromDecodedObject()
    {
        $request = (new CompanyCreditRequest())->setCompany(json_decode('{"externalId":"ext-1"}'));

        $this->assertInstanceOf(CreditCompanyEntity::class, $request->getCompany());
        $this->assertSame('ext-1', $request->getCompany()->getExternalId());
    }
}
