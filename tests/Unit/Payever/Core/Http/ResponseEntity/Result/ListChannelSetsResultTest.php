<?php

namespace Payever\Tests\Unit\Payever\Core\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Http\ResponseEntity\Result\ListChannelSetsResult;
use Payever\Tests\Unit\Payever\Core\Http\AbstractMessageEntityTestCase;

/**
 * Class ListChannelSetsResultEntityTest
 *
 * @see \Payever\Sdk\Core\Http\ResponseEntity\Result\ListChannelSetsResult
 */
class ListChannelSetsResultTest extends AbstractMessageEntityTestCase
{
    protected static $scheme = array(
        'id' => 'stub',
        'uuid' => 'stub-uuid',
        'channel_type' => 'shopware',
        'enabled' => true,
    );

    public function getEntity()
    {
        return new ListChannelSetsResult();
    }

    public function testApiUuidIsKept()
    {
        $entity = new ListChannelSetsResult(json_decode('{"uuid":"962f0f6c","channel_type":"shop"}'));

        $this->assertSame('962f0f6c', $entity->getUuid());
        $this->assertSame('shop', $entity->getChannelType());
    }
}
