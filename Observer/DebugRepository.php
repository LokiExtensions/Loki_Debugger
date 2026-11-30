<?php declare(strict_types=1);

namespace Loki\Debugger\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Loki\Components\Component\ComponentInterface;
use Loki\Debugger\Util\Debugger;
use Loki\Debugger\Util\DebuggerGate;

class DebugRepository implements ObserverInterface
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

        $component = $observer->getComponent();
        if (false === $component instanceof ComponentInterface) {
            return;
        }

        $this->debug('component', $component->getName());

        $viewModel = $component->getViewModel();
        if (is_object($viewModel)) {
            $this->debug('viewModel', get_class($viewModel));
        }

        $repository = $component->getRepository();
        if (is_object($repository)) {
            $this->debug('repository', get_class($repository));
        }

        $this->debug('validators', $component->getValidators());
        $this->debug('filters', $component->getFilters());
    }

    private function debug(string $name, $value): void
    {
        $this->debugger->add($name, $value);
    }
}
