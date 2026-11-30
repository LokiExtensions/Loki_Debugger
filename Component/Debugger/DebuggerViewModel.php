<?php declare(strict_types=1);

namespace Loki\Debugger\Component\Debugger;

use Loki\Components\Component\ComponentViewModel;
use Loki\Debugger\Util\Debugger;
use Loki\Debugger\Util\DebuggerGate;

class DebuggerViewModel extends ComponentViewModel
{
    public function __construct(
        private readonly Debugger $debugger,
        private readonly DebuggerGate $debuggerGate,
    ) {
    }

    public function getJsComponentName(): ?string
    {
        return 'LokiComponentsDebugger';
    }

    public function isAllowRendering(): bool
    {
        return $this->debuggerGate->isEnabled() && parent::isAllowRendering();
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->debugger->getData();
    }

    public function getDataAsJson(): string
    {
        return (string)json_encode(
            $this->getData(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE
        );
    }
}
