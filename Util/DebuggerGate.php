<?php declare(strict_types=1);

namespace Loki\Debugger\Util;

use Loki\Components\Config\Config;
use Magento\Developer\Helper\Data as DeveloperHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\State as AppState;
use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

class DebuggerGate implements ArgumentInterface
{
    public const ALLOW_PRODUCTION_PATH = 'loki_debugger/general/allow_production';

    public function __construct(
        private readonly Config $config,
        private readonly AppState $appState,
        private readonly DeveloperHelper $developerHelper,
        private readonly ModuleManager $moduleManager,
        private readonly ScopeConfigInterface $scopeConfig,
    ) {
    }

    public function isEnabled(): bool
    {
        if (false === $this->config->isDebug()) {
            return false;
        }

        if (false === $this->isAllowedMode()) {
            return false;
        }

        if (false === $this->moduleManager->isEnabled('Magento_Developer')) {
            return false;
        }

        return (bool)$this->developerHelper->isDevAllowed();
    }

    private function isAllowedMode(): bool
    {
        if ($this->appState->getMode() === AppState::MODE_DEVELOPER) {
            return true;
        }

        return $this->scopeConfig->isSetFlag(self::ALLOW_PRODUCTION_PATH, ScopeInterface::SCOPE_STORE);
    }
}
