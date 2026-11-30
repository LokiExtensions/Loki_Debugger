<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Unit\Component\Debugger;

use Loki\Debugger\Component\Debugger\DebuggerViewModel;
use Loki\Debugger\Util\Debugger;
use Loki\Debugger\Util\DebuggerGate;
use PHPUnit\Framework\TestCase;

class DebuggerViewModelTest extends TestCase
{
    public function testGetJsComponentName(): void
    {
        $viewModel = $this->createViewModel(new Debugger(), true);
        $this->assertSame('LokiComponentsDebugger', $viewModel->getJsComponentName());
    }

    public function testGetDataReturnsDebuggerData(): void
    {
        $debugger = new Debugger();
        $viewModel = $this->createViewModel($debugger, true);
        $this->assertSame([], $viewModel->getData());

        $debugger->add('component', 'loki-components.test.dummy1');
        $this->assertSame(['component' => 'loki-components.test.dummy1'], $viewModel->getData());
    }

    public function testRenderingIsAllowedWhenDebuggerIsEnabled(): void
    {
        $this->assertTrue($this->createViewModel(new Debugger(), true)->isAllowRendering());
    }

    public function testRenderingIsNotAllowedWhenDebuggerIsDisabled(): void
    {
        $this->assertFalse($this->createViewModel(new Debugger(), false)->isAllowRendering());
    }

    public function testGetDataAsJson(): void
    {
        $debugger = new Debugger();
        $debugger->add('component', '<script>alert(1)</script>');
        $debugger->add('invalid', "\xB1\x31");

        $json = $this->createViewModel($debugger, true)->getDataAsJson();

        $this->assertSame(
            ['component' => '<script>alert(1)</script>', 'invalid' => "\u{FFFD}1"],
            json_decode($json, true)
        );
        $this->assertStringContainsString("\n", $json);
    }

    public function testGetDataAsJsonWithoutData(): void
    {
        $this->assertSame('[]', $this->createViewModel(new Debugger(), true)->getDataAsJson());
    }

    private function createViewModel(Debugger $debugger, bool $enabled): DebuggerViewModel
    {
        $debuggerGate = $this->createStub(DebuggerGate::class);
        $debuggerGate->method('isEnabled')->willReturn($enabled);

        return new DebuggerViewModel($debugger, $debuggerGate);
    }
}
