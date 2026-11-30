<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Unit\Util;

use Loki\Debugger\Util\Debugger;
use PHPUnit\Framework\TestCase;
use stdClass;

class DebuggerTest extends TestCase
{
    public function testDataIsEmptyByDefault(): void
    {
        $this->assertSame([], (new Debugger())->getData());
    }

    public function testAddStoresScalarsArraysAndNull(): void
    {
        $debugger = new Debugger();
        $debugger->add('string', 'foobar');
        $debugger->add('int', 42);
        $debugger->add('bool', true);
        $debugger->add('array', ['foo', 'bar']);
        $debugger->add('null', null);

        $this->assertSame([
            'string' => 'foobar',
            'int' => 42,
            'bool' => true,
            'array' => ['foo', 'bar'],
            'null' => null,
        ], $debugger->getData());
    }

    public function testObjectsAreReplacedByTheirClassName(): void
    {
        $debugger = new Debugger();
        $debugger->add('object', new stdClass());
        $debugger->add('nested', ['foo' => ['bar' => new stdClass()]]);

        $this->assertSame([
            'object' => stdClass::class,
            'nested' => ['foo' => ['bar' => stdClass::class]],
        ], $debugger->getData());
    }

    public function testDeeplyNestedArraysAreTruncated(): void
    {
        $debugger = new Debugger();
        $debugger->add('deep', [[[[[['foo', 'bar']]]]]]);

        $this->assertSame(['deep' => [[[[['array(2)']]]]]], $debugger->getData());
    }

    public function testAddOverwritesExistingName(): void
    {
        $debugger = new Debugger();
        $debugger->add('component', 'first');
        $debugger->add('component', 'second');

        $this->assertSame(['component' => 'second'], $debugger->getData());
    }
}
