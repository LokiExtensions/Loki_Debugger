<?php declare(strict_types=1);

namespace Loki\Debugger\Util;

use Loki\Components\Config\Config;
use Magento\Developer\Helper\Data as DeveloperHelper;
use Magento\Framework\App\State as AppState;
use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class DebuggerGate implements ArgumentInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly AppState $appState,
        private readonly DeveloperHelper $developerHelper,
        private readonly ModuleManager $moduleManager,
    ) {
    }

    public function isEnabled(): bool
    {
        if (false === $this->config->isDebug()) {
            return false;
        }

        if ($this->appState->getMode() !== AppState::MODE_DEVELOPER) {
            return false;
        }

        if (false === $this->moduleManager->isEnabled('Magento_Developer')) {
            return false;
        }

        return (bool)$this->developerHelper->isDevAllowed();
    }
}
