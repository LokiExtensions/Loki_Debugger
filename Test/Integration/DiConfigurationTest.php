<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration;

use Loki\Components\Util\DefaultTargets;
use Loki\Debugger\Plugin\AddDebuggerDefaultTargetPlugin;
use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Loki\Debugger\Util\Debugger;
use Magento\Framework\App\ObjectManager;
use Magento\TestFramework\Interception\PluginList;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class DiConfigurationTest extends TestCase
{
    use DeveloperMode;

    public function testDefaultTargetsPluginIsRegistered(): void
    {
        $pluginInfo = ObjectManager::getInstance()->get(PluginList::class)->get(DefaultTargets::class, []);

        $this->assertArrayHasKey('Loki_Debugger::addDebuggerDefaultTarget', $pluginInfo);
        $this->assertSame(
            AddDebuggerDefaultTargetPlugin::class,
            ltrim($pluginInfo['Loki_Debugger::addDebuggerDefaultTarget']['instance'], '\\')
        );
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testDebuggerIsAddedToDefaultTargetsWhenEnabled(): void
    {
        $this->skipWithoutDeveloperMode();

        $targets = ObjectManager::getInstance()->create(DefaultTargets::class)->getTargets();

        $this->assertSame('loki-debugger.debugger', $targets['debugger'] ?? null);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testDebuggerIsNotAddedToDefaultTargetsWhenDisabled(): void
    {
        $targets = ObjectManager::getInstance()->create(DefaultTargets::class)->getTargets();

        $this->assertNotContains('loki-debugger.debugger', $targets);
    }

    public function testDebuggerIsSharedInstance(): void
    {
        $objectManager = ObjectManager::getInstance();
        $this->assertSame($objectManager->get(Debugger::class), $objectManager->get(Debugger::class));
    }
}
