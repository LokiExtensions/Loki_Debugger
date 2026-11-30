<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Observer;

use Loki\Components\Component\ComponentRegistry;
use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Loki\Debugger\Util\Debugger;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\ObjectManager as TestObjectManager;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class DebugRepositoryTest extends TestCase
{
    use DeveloperMode;

    protected function setUp(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $this->assertInstanceOf(TestObjectManager::class, $objectManager);
        $objectManager->removeSharedInstance(Debugger::class);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testRepositoryDispatchAddsComponentDetailsToDebugger(): void
    {
        $this->skipWithoutDeveloperMode();
        $objectManager = Bootstrap::getObjectManager();
        $component = $objectManager->get(ComponentRegistry::class)
            ->getComponentByName('loki-components.test.dummy1');

        $objectManager->get(EventManager::class)
            ->dispatch('loki_components_repository_dispatch', ['component' => $component]);

        $data = $objectManager->get(Debugger::class)->getData();
        $this->assertSame('loki-components.test.dummy1', $data['component'] ?? null);
        $this->assertSame(get_class($component->getViewModel()), $data['viewModel'] ?? null);
        $this->assertArrayNotHasKey('repository', $data);
        $this->assertSame($component->getValidators(), $data['validators'] ?? null);
        $this->assertSame($component->getFilters(), $data['filters'] ?? null);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testBlocksEventAddsBlocksToDebugger(): void
    {
        $this->skipWithoutDeveloperMode();
        $objectManager = Bootstrap::getObjectManager();
        $blocks = ['loki-components.test.dummy1', 'loki-debugger.debugger'];

        $objectManager->get(EventManager::class)->dispatch('loki_components_blocks', ['blocks' => $blocks]);

        $this->assertSame($blocks, $objectManager->get(Debugger::class)->getData()['blocks'] ?? null);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testNothingIsCollectedWhenDebugIsDisabled(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $component = $objectManager->get(ComponentRegistry::class)
            ->getComponentByName('loki-components.test.dummy1');
        $eventManager = $objectManager->get(EventManager::class);

        $eventManager->dispatch('loki_components_repository_dispatch', ['component' => $component]);
        $eventManager->dispatch('loki_components_blocks', ['blocks' => ['loki-components.test.dummy1']]);

        $this->assertSame([], $objectManager->get(Debugger::class)->getData());
    }
}
