<?php declare(strict_types=1);

namespace Loki\Debugger\Plugin;

use Loki\Components\Util\DefaultTargets;
use Loki\Debugger\Util\DebuggerGate;

class AddDebuggerDefaultTargetPlugin
{
    public function __construct(
        private readonly DebuggerGate $debuggerGate,
    ) {
    }

    /**
     * @param string[] $targets
     * @return string[]
     */
    public function afterGetTargets(DefaultTargets $subject, array $targets): array
    {
        if (false === $this->debuggerGate->isEnabled()) {
            return $targets;
        }

        $targets['debugger'] = 'loki-debugger.debugger';

        return $targets;
    }
}
