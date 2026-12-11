<?php

namespace Payever\Tests\Unit\Payever\Core\Helper;

use Payever\Sdk\Core\Helper\DataHelper;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Http\RequestEntity\Action\PaymentItemEntity;
use PHPUnit\Framework\TestCase;

/**
 * Class DataHelperTest
 *
 * This class is designed to test the DataHelper class and especially the getEntityInstance and getEntityList
 * methods.
 *
 * @see \Payever\Sdk\Core\Helper\DataHelper
 */
class DataHelperTest extends TestCase
{
    public function testItReturnsNullWhenDataIsEmpty()
    {
        $this->assertNull(DataHelper::getEntityInstance(null, RequestEntity::class));
    }

    public function testItReturnsNullForEmptyJsonObject()
    {
        $this->assertNull(DataHelper::getEntityInstance(json_decode('{}'), RequestEntity::class));
        $this->assertInstanceOf(
            RequestEntity::class,
            DataHelper::getEntityInstance(json_decode('{"some":null}'), RequestEntity::class)
        );
    }

    public function testItKeepsEmptyEntityInstance()
    {
        $instance = new PaymentItemEntity();

        $this->assertSame($instance, DataHelper::getEntityInstance($instance, PaymentItemEntity::class));
    }

    public function testItReturnsSameInstanceWhenDataIsAnInstanceOfClass()
    {
        $instance = new RequestEntity([]);
        $this->assertSame($instance, DataHelper::getEntityInstance($instance, RequestEntity::class));
    }

    public function testItReturnsNullWhenDataIsNeitherObjectNorArray()
    {
        $this->assertNull(DataHelper::getEntityInstance('not an array or object', RequestEntity::class));
    }

    public function testItCreatesClassInstanceWhenDataIsAnArray()
    {
        $this->assertInstanceOf(RequestEntity::class, DataHelper::getEntityInstance(['some' => 'data'], RequestEntity::class));
    }

    /**
     * @return array
     */
    public static function listProvider()
    {
        return array(
            'list of objects' => array(array(array('identifier' => 'a'))),
            'list of scalars' => array(array(1, 2)),
            'decoded list' => array(json_decode('[{"identifier":"a"}]')),
        );
    }

    /**
     * A list is not a single object, so no entity is made from it.
     *
     * @dataProvider listProvider
     *
     * @param mixed $value
     */
    public function testItReturnsNullForList($value)
    {
        $this->assertNull(DataHelper::getEntityInstance($value, PaymentItemEntity::class));
    }

    public function testItReturnsNullForJsonString()
    {
        $this->assertNull(DataHelper::getEntityInstance('{"some":"data"}', RequestEntity::class));
    }

    public function testGetDateTimeKeepsDateTimeInstance()
    {
        $date = new \DateTime('2024-03-15 10:00:00');

        $this->assertSame($date, DataHelper::getDateTime($date));
    }

    public function testGetDateTimeCopiesImmutable()
    {
        $immutable = new \DateTimeImmutable('2024-03-15 10:00:00.123456', new \DateTimeZone('Europe/Berlin'));

        $date = DataHelper::getDateTime($immutable);

        $this->assertInstanceOf(\DateTime::class, $date);
        $this->assertSame($immutable->format('Y-m-d H:i:s.u P'), $date->format('Y-m-d H:i:s.u P'));
        $this->assertSame('Europe/Berlin', $date->getTimezone()->getName());
    }

    public function testGetDateTimeParsesString()
    {
        $date = DataHelper::getDateTime('2024-03-15T10:00:00+02:00');

        $this->assertInstanceOf(\DateTime::class, $date);
        $this->assertSame('2024-03-15T10:00:00+02:00', $date->format(DATE_ATOM));
    }

    /**
     * @return array
     */
    public static function invalidDateProvider()
    {
        return array(
            'null' => array(null),
            'empty string' => array(''),
            'invalid string' => array('not a date'),
            'false' => array(false),
            'int' => array(1710496800),
            'array' => array(array('2024-03-15')),
        );
    }

    /**
     * @dataProvider invalidDateProvider
     *
     * @param mixed $value
     */
    public function testGetDateTimeReturnsNullForEmptyOrInvalidValue($value)
    {
        $this->assertNull(DataHelper::getDateTime($value));
    }

    /**
     * @return array
     */
    public static function invalidEntityListProvider()
    {
        return array(
            'null' => array(null),
            'empty array' => array(array()),
            'empty string' => array(''),
            'JSON string' => array('[{"identifier":"a"}]'),
            'int' => array(5),
            'false' => array(false),
            'object' => array(new \stdClass()),
            'only empty items' => array(array(array(), null)),
        );
    }

    /**
     * @dataProvider invalidEntityListProvider
     *
     * @param mixed $value
     */
    public function testGetEntityListReturnsNullForEmptyOrInvalidValue($value)
    {
        $this->assertNull(DataHelper::getEntityList($value, PaymentItemEntity::class));
    }

    public function testGetEntityListMakesEntitiesFromArrays()
    {
        $list = DataHelper::getEntityList(
            array(array('identifier' => 'a'), array('identifier' => 'b')),
            PaymentItemEntity::class
        );

        $this->assertCount(2, $list);
        $this->assertContainsOnlyInstancesOf(PaymentItemEntity::class, $list);
        $this->assertSame('a', $list[0]->getIdentifier());
        $this->assertSame('b', $list[1]->getIdentifier());
    }

    public function testGetEntityListMakesEntitiesFromDecodedObjects()
    {
        $list = DataHelper::getEntityList(json_decode('[{"identifier":"a"}]'), PaymentItemEntity::class);

        $this->assertCount(1, $list);
        $this->assertSame('a', $list[0]->getIdentifier());
    }

    public function testGetEntityListKeepsInstancesAndSkipsInvalidItems()
    {
        $instance = new PaymentItemEntity(array('identifier' => 'a'));

        $list = DataHelper::getEntityList(
            array($instance, null, 5, '', array(1, 2), array('identifier' => 'b')),
            PaymentItemEntity::class
        );

        $this->assertCount(2, $list);
        $this->assertSame($instance, $list[0]);
        $this->assertSame('b', $list[1]->getIdentifier());
    }

    public function testGetEntityListSkipsEmptyJsonObjects()
    {
        $list = DataHelper::getEntityList(json_decode('[{},{"identifier":"a"}]'), PaymentItemEntity::class);

        $this->assertCount(1, $list);
        $this->assertSame('a', $list[0]->getIdentifier());
    }

    public function testGetEntityListReindexesKeys()
    {
        $list = DataHelper::getEntityList(
            array(0 => array('identifier' => 'a'), 2 => array('identifier' => 'b')),
            PaymentItemEntity::class
        );

        $this->assertSame(array(0, 1), array_keys($list));
        $this->assertSame('b', $list[1]->getIdentifier());
    }

    public function testGetEntityListAcceptsListKeyedByName()
    {
        $list = DataHelper::getEntityList(
            array('x' => array('identifier' => 'a'), 'y' => new PaymentItemEntity(array('identifier' => 'b'))),
            PaymentItemEntity::class
        );

        $this->assertSame(array(0, 1), array_keys($list));
        $this->assertSame('a', $list[0]->getIdentifier());
        $this->assertSame('b', $list[1]->getIdentifier());
    }

    /**
     * @return array
     */
    public static function isEmptyProvider()
    {
        return array(
            'null' => array(null, true),
            'empty string' => array('', true),
            'empty array' => array(array(), true),
            'empty object' => array(new \stdClass(), true),
            'string' => array('abc', false),
            'invalid JSON' => array('{not json', false),
            'JSON list' => array('[1]', false),
            'zero' => array(0, false),
            'zero string' => array('0', false),
            'false' => array(false, false),
            'array' => array(array(array()), false),
            'object' => array((object) array('a' => 1), false),
            'entity' => array(new PaymentItemEntity(), false),
        );
    }

    /**
     * @dataProvider isEmptyProvider
     *
     * @param mixed $value
     * @param bool  $expected
     */
    public function testIsEmpty($value, $expected)
    {
        $this->assertSame($expected, DataHelper::isEmpty($value));
    }
}
