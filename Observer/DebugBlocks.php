<?php declare(strict_types=1);

namespace Loki\Debugger\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Loki\Debugger\Util\Debugger;
use Loki\Debugger\Util\DebuggerGate;

class DebugBlocks implements ObserverInterface
{
    public function __construct(
        private readonly Debugger $debugger,
        private readonly DebuggerGate $debuggerGate,
    ) {
    }

    public function execute(Observer $observer): void
    {
        if (false === $this->debuggerGate->isEnabled()) {
            return;
        }

        $blocks = $observer->getBlocks();
        $this->debugger->add('blocks', $blocks);
    }
}
