<?php

namespace Payever\Tests\Unit\Payever\Core\Http\Client;

use Payever\Sdk\Core\Http\Client\RequestEncoder;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Core\Http\RequestBuilder;
use PHPUnit\Framework\TestCase;

/**
 * The body encoding follows the Content-Type media type, whatever the header's case or parameters.
 *
 * @see \Payever\Sdk\Core\Http\Client\RequestEncoder::encodeBody()
 */
class RequestEncoderTest extends TestCase
{
    private const DATA = ['amount' => 100, 'cart' => [['sku' => 'a']]];

    public static function contentTypeProvider(): array
    {
        $json = '{"amount":100,"cart":[{"sku":"a"}]}';
        $form = http_build_query(self::DATA);

        return [
            'Content-Type: application/json' => ['Content-Type', 'application/json', $json],
            'content-type: application/json' => ['content-type', 'application/json', $json],
            'Content-Type: application/json; charset=utf-8' => [
                'Content-Type',
                'application/json; charset=utf-8',
                $json,
            ],
            'Content-Type: Application/JSON' => ['Content-Type', 'Application/JSON', $json],
            'Content-Type: application/x-www-form-urlencoded; charset=UTF-8' => [
                'Content-Type',
                'application/x-www-form-urlencoded; charset=UTF-8',
                $form,
            ],
            'no Content-Type' => [null, null, ['amount' => 100, 'cart' => '[{"sku":"a"}]']],
        ];
    }

    /**
     * @dataProvider contentTypeProvider
     *
     * @param string|array $expectedBody
     */
    public function testBodyFollowsMediaType(?string $name, ?string $value, $expectedBody)
    {
        $builder = RequestBuilder::post('https://example.com/api')
            ->setRequestEntity($this->createRequestEntity(self::DATA));
        if ($name !== null) {
            $builder->addHeader($name, $value);
        }

        $httpRequest = (new RequestEncoder())->encode($builder->build());

        $this->assertSame($expectedBody, $httpRequest->getBody());
        if ($name !== null) {
            // The header itself is sent as the caller wrote it.
            $this->assertSame($value, $httpRequest->getHeaders()[$name]);
        }
    }

    private function createRequestEntity(array $data): RequestEntity
    {
        return new class ($data) extends RequestEntity {
            /** @var mixed */
            protected $amount;

            /** @var mixed */
            protected $cart;
        };
    }
}
