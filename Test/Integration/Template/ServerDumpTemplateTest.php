<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Template;

use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Loki\Debugger\Test\Integration\Traits\LayoutLoader;
use Loki\Debugger\Util\Debugger;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\ObjectManager as TestObjectManager;
use PHPUnit\Framework\TestCase;
use stdClass;

#[AppArea('frontend')]
class ServerDumpTemplateTest extends TestCase
{
    use DeveloperMode;
    use LayoutLoader;

    protected function setUp(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $this->assertInstanceOf(TestObjectManager::class, $objectManager);
        $objectManager->removeSharedInstance(Debugger::class);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testServerDumpContainsDebuggerData(): void
    {
        $debugger = Bootstrap::getObjectManager()->get(Debugger::class);
        $debugger->add('component', 'loki-debugger-test-component');
        $debugger->add('blocks', ['loki-debugger-test-block']);

        $html = $this->renderDebugger();

        $this->assertMatchesRegularExpression('#<pre>\{.*&quot;loki-debugger-test-component&quot;.*\}</pre>#s', $html);
        $this->assertStringContainsString('loki-debugger-test-block', $html);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testServerDumpIsEscaped(): void
    {
        $debugger = Bootstrap::getObjectManager()->get(Debugger::class);
        $debugger->add('component', '</pre><script>alert("loki")</script>');
        $debugger->add('object', new stdClass());

        $html = $this->renderDebugger();

        $this->assertStringNotContainsString('<script>alert(', $html);
        $this->assertStringContainsString('&lt;/pre&gt;&lt;script&gt;alert(', $html);
        $this->assertStringContainsString('&quot;stdClass&quot;', $html);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testServerDumpIsEmptyArrayWithoutData(): void
    {
        $html = $this->renderDebugger();

        $this->assertStringContainsString('<pre>[]</pre>', $html);
        $this->assertStringNotContainsString('loki-debugger-test-component', $html);
    }

    private function renderDebugger(): string
    {
        $this->skipWithoutDeveloperMode();

        $layout = $this->loadLayout(['default', 'loki_components']);
        $block = $layout->getBlock('loki-debugger.debugger');
        $this->assertInstanceOf(AbstractBlock::class, $block);

        return (string)$block->toHtml();
    }
}
