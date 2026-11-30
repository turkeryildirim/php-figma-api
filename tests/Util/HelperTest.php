<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Util;

use Turker\FigmaAPI\Enums\Style\StyleTypeEnum;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\Common\CursorType;
use Turker\FigmaAPI\Types\Common\VectorType;
use Turker\FigmaAPI\Types\File\StyleType;
use Turker\FigmaAPI\Util\Helper;
use TypeError;

final class HelperTest extends AbstractBaseTestCase
{
    public function testToHttpQueryWithNoParams(): void
    {
        $result = Helper::toHttpQuery('');
        $this->assertEquals('', $result);

        $result = Helper::toHttpQuery([]);
        $this->assertEquals('', $result);
    }
    public function testToHttpQueryWithParams(): void
    {
        $result = Helper::toHttpQuery('a=b&c=d');
        $this->assertEquals('?a=b&c=d', $result);

        $result = Helper::toHttpQuery(['a' => 'b','c' => 'd']);
        $this->assertEquals('?a=b&c=d', $result);
    }
    public function testToHttpQueryWithEmptyParams(): void
    {
        $result = Helper::toHttpQuery('a=b&c=d&e=&f=null');
        $this->assertEquals('?a=b&c=d&e=&f=null', $result);

        $result = Helper::toHttpQuery(['a' => 'b','c' => 'd','e' => '','f' => null]);
        $this->assertEquals('?a=b&c=d&e=&f=null', $result);
    }
    public function testToHttpQueryTypeException(): void
    {
        $this->expectException(TypeError::class);
        Helper::toHttpQuery(1);
    }
    public function testGetEnv()
    {
        $_SERVER['test'] = 'test';
        $this->assertEquals('test', Helper::getEnv('test'));

        $this->assertNull(Helper::getEnv('testing'));
    }
    public function testGetEnvTypeException(): void
    {
        $this->expectException(TypeError::class);
        Helper::getEnv(1);
    }
    public function testStringToArrayMatrix(): void
    {
        $test  = '1,[2],3,4[,5,]6, 7   ,8, 9';
        $array = Helper::toArrayMatrix($test);
        $this->assertIsArray($array);
        $this->assertCount(3, $array);
        $this->assertEquals('1', $array[0][0]);
    }
    public function testInvalidStringToArrayMatrix(): void
    {
        $test = '12345';
        $this->assertNull(Helper::toArrayMatrix($test));

        $test = '1,[2],3,4[,5,]6, 7   ,8';
        $this->assertNull(Helper::toArrayMatrix($test));
    }
    public function testJsonEncode(): void
    {
        $str = 'abcdefghi';
        $this->assertEquals('"' . $str . '"', Helper::jsonEncode($str));

        $array = ['a' => 1, 'b' => 2, 'c' => 3];
        $json  = Helper::jsonEncode($array);
        $this->assertEquals('{"a":1,"b":2,"c":3}', $json);
    }
    public function testInvalidJsonEncode(): void
    {
        $str = "xB1\xB2\xB3";
        $this->assertNull(Helper::jsonEncode($str));
    }
    public function testJsonDecode(): void
    {
        $str   = '{"a":1,"b":2,"c":3}';
        $array = Helper::jsonDecode($str);
        $this->assertIsArray($array);
        $this->assertCount(3, $array);
        $this->assertEquals('1', $array['a']);
    }
    public function testInvalidJsonDecode(): void
    {
        $str   = "{'a': '1',}";
        $array = Helper::jsonDecode($str);
        $this->assertIsArray($array);
        $this->assertCount(0, $array);
    }
    public function testMakeInteger(): void
    {
        $number = Helper::makeInteger("1");
        $this->assertEquals('1', $number);
    }
    public function testMakeIntegerWithDefault(): void
    {
        $number = Helper::makeInteger([], 5);
        $this->assertEquals('5', $number);
    }
    public function testInvalidMakeInteger(): void
    {
        $number = Helper::makeInteger("1as");
        $this->assertNull($number);

        $number = Helper::makeInteger("asdasd");
        $this->assertNull($number);
    }
    public function testInvalidMakeIntegerWithDefault(): void
    {
        $this->expectException(TypeError::class);
        Helper::makeInteger([], '5');
    }
    public function testMakeBoolean(): void
    {
        $bool = Helper::makeBoolean("true");
        $this->assertTrue($bool);
    }
    public function testMakeBooleanWithDefault(): void
    {
        $bool = Helper::makeBoolean("aaa", false);
        $this->assertFalse($bool);
    }
    public function testInvalidMakeBoolean(): void
    {
        $bool = Helper::makeBoolean("asd");
        $this->assertNull($bool);
    }
    public function testInvalidMakeBooleanWithDefault(): void
    {
        $this->expectException(TypeError::class);
        Helper::makeBoolean("aaa", 5);
    }
    public function testMakeArrayOfObjects()
    {
        $array = Helper::makeArrayOfObjects(
            [['x' => 5, 'y' => 6],['x' => 7, 'y' => 8]],
            VectorType::class
        );
        $this->assertInstanceOf(VectorType::class, $array[0]);
        $this->assertEquals('7', $array[1]->x);
    }
    public function testMakeArrayOfObjects2()
    {
        $array = Helper::makeArrayOfObjects(
            [['x' => null, 'y' => null],['x' => null, 'y' => null]],
            CursorType::class
        );
        $this->assertNull($array);
    }
    public function testInvalidMakeArrayOfObjects()
    {
        $array = Helper::makeArrayOfObjects(['a'], VectorType::class);
        $this->assertNull($array);
    }
    public function testInvalidMakeArrayOfObjects2()
    {
        $array = Helper::makeArrayOfObjects(['a'], '');
        $this->assertNull($array);
    }
    public function testMakeObject()
    {
        $obj = Helper::makeObject(['x' => 7, 'y' => 8], VectorType::class);
        $this->assertInstanceOf(VectorType::class, $obj);
        $this->assertEquals('7', $obj->x);
    }
    public function testInvalidMakeObject()
    {
        $obj = Helper::makeObject(['a' => 'b'], VectorType::class);
        $this->assertInstanceOf(VectorType::class, $obj);
        $this->assertEquals('0', $obj->x);
    }
    public function testInvalidMakeObject2()
    {
        $this->expectException(TypeError::class);
        Helper::makeObject(['a' => 'b'], StyleType::class);
    }
    public function testInvalidMakeObject3()
    {
        $obj = Helper::makeObject(['a' => 'b'], '');
        $this->assertNull($obj);
    }
    public function testMakeFromEnum()
    {
        $val = Helper::makeFromEnum('GRID', StyleTypeEnum::class);
        $this->assertEquals('GRID', $val);
    }
    public function testMakeFromEnumWithDefault()
    {
        $val = Helper::makeFromEnum('aaa', StyleTypeEnum::class, 'GRID');
        $this->assertEquals('GRID', $val);
    }
    public function testInvalidMakeFromEnum()
    {
        $val = Helper::makeFromEnum('', StyleTypeEnum::class);
        $this->assertNull($val);
    }
    public function testInvalidMakeFromEnum2()
    {
        $val = Helper::makeFromEnum('GRID', '');
        $this->assertNull($val);
    }
    public function testInvalidMakeFromEnum3()
    {
        $val = Helper::makeFromEnum('GRID', 'GRID');
        $this->assertNull($val);
    }
    public function testInvalidMakeFromEnum4()
    {
        $val = Helper::makeFromEnum('aaaa', StyleTypeEnum::class);
        $this->assertNull($val);
    }
    public function testJsonEncodeAndDecodeWithInvalidDepth(): void
    {
        $this->assertNull(Helper::jsonEncode(['a' => 1], 0, 0));
        $this->assertSame([], Helper::jsonDecode('{"a":1}', true, 0));
    }
    public function testAsStringAndNullableStringHappyPaths(): void
    {
        $this->assertSame('hello', Helper::asString('hello'));
        $this->assertSame('hello', Helper::asNullableString('hello'));
        $this->assertNull(Helper::asNullableString(null));
    }
    public function testAsStringThrowsTypeErrorOnInvalidInput(): void
    {
        $this->expectException(TypeError::class);
        Helper::asString(123);
    }
    public function testAsNullableStringThrowsTypeErrorOnInvalidInput(): void
    {
        $this->expectException(TypeError::class);
        Helper::asNullableString(123);
    }
    public function testAsNumberAndNullableNumberHappyPaths(): void
    {
        $this->assertSame(10, Helper::asNumber(10));
        $this->assertSame(1.5, Helper::asNumber(1.5));
        $this->assertSame(0, Helper::asNumber(null, 0));
        $this->assertSame(2.5, Helper::asNullableNumber(2.5));
        $this->assertNull(Helper::asNullableNumber(null));
    }
    public function testAsNumberThrowsTypeErrorOnInvalidInput(): void
    {
        $this->expectException(TypeError::class);
        Helper::asNumber('10');
    }
    public function testAsNullableNumberThrowsTypeErrorOnInvalidInput(): void
    {
        $this->expectException(TypeError::class);
        Helper::asNullableNumber('10');
    }
    public function testAsNullableScalarHappyAndSadPaths(): void
    {
        $this->assertNull(Helper::asNullableScalar(null));
        $this->assertSame('abc', Helper::asNullableScalar('abc'));
        $this->assertSame(42, Helper::asNullableScalar(42));
        $this->assertSame(3.14, Helper::asNullableScalar(3.14));

        $this->expectException(TypeError::class);
        Helper::asNullableScalar(['not-scalar']);
    }
    public function testAsArrayAndTypedArrayHelpersHappyPaths(): void
    {
        $this->assertSame(['a' => 1], Helper::asArray(['a' => 1]));
        $this->assertNull(Helper::asNullableArray(null));
        $this->assertSame(['x'], Helper::asNullableArray(['x']));
        $this->assertNull(Helper::asNullableStringArray(null));
        $this->assertSame(['a', 'b'], Helper::asNullableStringArray(['a', 'b']));
        $this->assertNull(Helper::asNullableNumberArray(null));
        $this->assertSame([1, 2.5], Helper::asNullableNumberArray([1, 2.5]));
    }
    public function testAsArrayThrowsTypeErrorOnInvalidInput(): void
    {
        $this->expectException(TypeError::class);
        Helper::asArray('invalid');
    }
    public function testAsNullableStringArrayThrowsTypeErrorOnInvalidElement(): void
    {
        $this->expectException(TypeError::class);
        Helper::asNullableStringArray(['ok', 123]);
    }
    public function testAsNullableNumberArrayThrowsTypeErrorOnInvalidElement(): void
    {
        $this->expectException(TypeError::class);
        Helper::asNullableNumberArray([1, 'bad']);
    }

    public function testToArrayMatrixEmptyAndToTransformMatrixHappyAndSadPaths(): void
    {
        $this->assertNull(Helper::toArrayMatrix(''));
        $this->assertNull(Helper::toTransformMatrix(null));
        $this->assertNull(Helper::toTransformMatrix([]));
        $this->assertSame([[1, 0, 0], [0, 1, 0]], Helper::toTransformMatrix([[1, 0, 0], [0, 1, 0]]));
        $this->assertSame([['1', '2', '3'], ['4', '5', '6'], ['7', '8', '9']], Helper::toTransformMatrix('1,2,3,4,5,6,7,8,9'));

        $this->expectException(TypeError::class);
        Helper::toTransformMatrix([[1, 'bad', 0]]);
    }

    public function testMakeBooleanFalseStringAndGetenvCliFallback(): void
    {
        $this->assertFalse(Helper::makeBoolean('false'));

        putenv('FIGMA_TEST_HELPER_VAR=hello_cli');
        unset($_SERVER['FIGMA_TEST_HELPER_VAR']);
        $this->assertSame('hello_cli', Helper::getenv('FIGMA_TEST_HELPER_VAR'));
        putenv('FIGMA_TEST_HELPER_VAR');
        $this->assertNull(Helper::getenv('FIGMA_TEST_HELPER_VAR'));
    }
}
