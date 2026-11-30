<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Unit\Observer;

use Loki\Debugger\Observer\DebugBlocks;
use Loki\Debugger\Util\Debugger;
use Loki\Debugger\Util\DebuggerGate;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

class DebugBlocksTest extends TestCase
{
    public function testBlocksAreAddedToDebugger(): void
    {
        $blocks = ['loki-components.test.dummy1', 'loki-debugger.debugger'];
        $debugger = new Debugger();

        $this->createObserver($debugger, true)->execute(new Observer(['blocks' => $blocks]));

        $this->assertSame(['blocks' => $blocks], $debugger->getData());
    }

    public function testMissingBlocksAreAddedAsNull(): void
    {
        $debugger = new Debugger();

        $this->createObserver($debugger, true)->execute(new Observer());

        $this->assertSame(['blocks' => null], $debugger->getData());
    }

    public function testNothingIsAddedWhenDebuggerIsDisabled(): void
    {
        $debugger = new Debugger();

        $this->createObserver($debugger, false)->execute(new Observer(['blocks' => ['foo']]));

        $this->assertSame([], $debugger->getData());
    }

    private function createObserver(Debugger $debugger, bool $enabled): DebugBlocks
    {
        $debuggerGate = $this->createStub(DebuggerGate::class);
        $debuggerGate->method('isEnabled')->willReturn($enabled);

        return new DebugBlocks($debugger, $debuggerGate);
    }
}
