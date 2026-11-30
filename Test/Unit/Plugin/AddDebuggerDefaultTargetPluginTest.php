<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Unit\Plugin;

use Loki\Components\Util\DefaultTargets;
use Loki\Debugger\Plugin\AddDebuggerDefaultTargetPlugin;
use Loki\Debugger\Util\DebuggerGate;
use PHPUnit\Framework\TestCase;

class AddDebuggerDefaultTargetPluginTest extends TestCase
{
    public function testDebuggerIsAddedWhenDebuggerIsEnabled(): void
    {
        $targets = $this->createPlugin(true)->afterGetTargets(new DefaultTargets(), ['foo' => 'bar']);

        $this->assertSame(['foo' => 'bar', 'debugger' => 'loki-debugger.debugger'], $targets);
    }

    public function testTargetsAreUntouchedWhenDebuggerIsDisabled(): void
    {
        $targets = $this->createPlugin(false)->afterGetTargets(new DefaultTargets(), ['foo' => 'bar']);

        $this->assertSame(['foo' => 'bar'], $targets);
    }

    private function createPlugin(bool $enabled): AddDebuggerDefaultTargetPlugin
    {
        $debuggerGate = $this->createStub(DebuggerGate::class);
        $debuggerGate->method('isEnabled')->willReturn($enabled);

        return new AddDebuggerDefaultTargetPlugin($debuggerGate);
    }
}
