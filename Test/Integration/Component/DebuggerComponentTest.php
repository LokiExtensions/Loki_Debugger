<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Component;

use Loki\Components\Component\Component;
use Loki\Components\Component\ComponentRegistry;
use Loki\Components\Config\XmlConfig;
use Loki\Debugger\Component\Debugger\DebuggerViewModel;
use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Magento\Framework\App\ObjectManager;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class DebuggerComponentTest extends TestCase
{
    use DeveloperMode;

    public function testDebuggerComponentIsRegistered(): void
    {
        $component = $this->getComponentRegistry()->getComponentByName('loki-debugger.debugger');

        $this->assertInstanceOf(Component::class, $component);
        $this->assertSame('loki-debugger.debugger', $component->getName());
        $this->assertInstanceOf(DebuggerViewModel::class, $component->getViewModel());
        $this->assertNull($component->getRepository());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testOtherComponentsTargetTheDebuggerWhenEnabled(): void
    {
        $this->skipWithoutDeveloperMode();

        $component = $this->getComponentRegistry()->getComponentByName('loki-components.test.dummy1');
        $this->assertContains('loki-debugger.debugger', $component->getTargets());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testOtherComponentsDoNotTargetTheDebuggerWhenDisabled(): void
    {
        $component = $this->getComponentRegistry()->getComponentByName('loki-components.test.dummy1');
        $this->assertNotContains('loki-debugger.debugger', $component->getTargets());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testDebuggerIsNotRenderedWhenDisabled(): void
    {
        $component = $this->getComponentRegistry()->getComponentByName('loki-debugger.debugger');
        $this->assertFalse($component->getViewModel()->isAllowRendering());
    }

    private function getComponentRegistry(): ComponentRegistry
    {
        $objectManager = ObjectManager::getInstance();

        return $objectManager->create(ComponentRegistry::class, [
            'xmlConfig' => $objectManager->create(XmlConfig::class),
        ]);
    }
}
