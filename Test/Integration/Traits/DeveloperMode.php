<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Traits;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\State as AppState;

trait DeveloperMode
{
    private function skipWithoutDeveloperMode(): void
    {
        if (ObjectManager::getInstance()->get(AppState::class)->getMode() !== AppState::MODE_DEVELOPER) {
            $this->markTestSkipped('The Loki Debugger is only enabled in developer mode');
        }
    }
}
