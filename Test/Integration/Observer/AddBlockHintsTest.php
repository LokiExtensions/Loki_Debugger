<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Observer;

use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\DataObject;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class AddBlockHintsTest extends TestCase
{
    use DeveloperMode;

    private const TEMPLATE = 'Loki_Debugger::component/debugger/tab-button/generic.phtml';
    private const COMPONENT = 'loki-components.test.dummy1';

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testHintsAreAddedToComponentsWhenDebugIsEnabled(): void
    {
        $this->skipWithoutDeveloperMode();

        $html = $this->dispatch(self::COMPONENT);

        $this->assertStringStartsWith('<!-- LOKI DEBUGGER: SORT ORDER: 0 -->', $html);
        $this->assertStringContainsString('<!-- LOKI DEBUGGER: BLOCK: ' . self::COMPONENT . ' -->', $html);
        $this->assertMatchesRegularExpression(
            '#<!-- LOKI DEBUGGER: TEMPLATE: [^/]\S*/view/frontend/templates/component/debugger/tab-button/generic\.phtml -->#',
            $html
        );
        $root = ObjectManager::getInstance()->get(DirectoryList::class)->getRoot();
        $this->assertStringNotContainsString('TEMPLATE: ' . $root, $html);
        $this->assertStringEndsWith('>example</div>', $html);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testNoHintsAreAddedToOtherBlocks(): void
    {
        $this->assertSame('<div>example</div>', $this->dispatch('loki-debugger.test.block'));
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testNoHintsAreAddedWhenDebugIsDisabled(): void
    {
        $html = $this->dispatch(self::COMPONENT);

        $this->assertStringNotContainsString('LOKI DEBUGGER', $html);
        $this->assertStringEndsWith('>example</div>', $html);
    }

    private function dispatch(string $blockName): string
    {
        $objectManager = ObjectManager::getInstance();
        $layout = $objectManager->create(LayoutInterface::class);
        $block = $layout->createBlock(Template::class, $blockName, [
            'data' => ['template' => self::TEMPLATE],
        ]);

        $transport = new DataObject(['html' => '<div>example</div>']);
        $objectManager->get(EventManager::class)->dispatch(
            'view_block_abstract_to_html_after',
            ['block' => $block, 'transport' => $transport]
        );

        return (string)$transport->getHtml();
    }
}
