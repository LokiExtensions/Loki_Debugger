<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Unit\Observer;

use Loki\Components\Config\XmlConfig;
use Loki\Debugger\Observer\AddBlockHints;
use Loki\Debugger\Util\DebuggerGate;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\DataObject;
use Magento\Framework\Event;
use Magento\Framework\Event\Observer;
use Magento\Framework\View\Element\Template;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AddBlockHintsTest extends TestCase
{
    private const ROOT = '/var/www/magento';
    private const COMPONENT = 'loki-components.example';

    public function testHtmlIsUntouchedWhenDebuggerIsDisabled(): void
    {
        $transport = $this->execute(false, "  <div>foo</div>\n", $this->createBlock(self::COMPONENT));

        $this->assertSame("  <div>foo</div>\n", $transport->getHtml());
    }

    public function testHtmlIsUntouchedForNonComponentBlocks(): void
    {
        $transport = $this->execute(true, "  <div>foo</div>\n", $this->createBlock('example.block'));

        $this->assertSame("  <div>foo</div>\n", $transport->getHtml());
    }

    public function testHtmlIsUntouchedForNonBlocks(): void
    {
        $transport = $this->execute(true, '<div>foo</div>', new DataObject(['name_in_layout' => self::COMPONENT]));

        $this->assertSame('<div>foo</div>', $transport->getHtml());
    }

    public function testHintsAreAddedForComponents(): void
    {
        $block = $this->createBlock(
            self::COMPONENT,
            self::ROOT . '/vendor/loki/magento2-debugger/view/frontend/templates/example.phtml',
            '42'
        );

        $transport = $this->execute(true, "  <div>foo</div>\n", $block);

        $this->assertSame(
            "<!-- LOKI DEBUGGER: SORT ORDER: 42 -->\n"
            . "<!-- LOKI DEBUGGER: BLOCK: loki-components.example -->\n"
            . "<!-- LOKI DEBUGGER: TEMPLATE: vendor/loki/magento2-debugger/view/frontend/templates/example.phtml -->\n"
            . "  <div>foo</div>\n",
            $transport->getHtml()
        );
    }

    public function testTemplatePathOutsideRootIsKept(): void
    {
        $transport = $this->execute(true, '<div>foo</div>', $this->createBlock(self::COMPONENT, '/tmp/example.phtml'));

        $this->assertStringContainsString('<!-- LOKI DEBUGGER: TEMPLATE: /tmp/example.phtml -->', $transport->getHtml());
    }

    public function testMissingSortOrderIsCastToZero(): void
    {
        $transport = $this->execute(true, '<div>foo</div>', $this->createBlock(self::COMPONENT));

        $this->assertStringStartsWith("<!-- LOKI DEBUGGER: SORT ORDER: 0 -->\n", (string)$transport->getHtml());
    }

    #[DataProvider('getUnsafeTemplateFiles')]
    public function testCommentsCanNotBeClosed(string $templateFile, string $expected): void
    {
        $transport = $this->execute(true, '<div>foo</div>', $this->createBlock(self::COMPONENT, $templateFile));
        $html = (string)$transport->getHtml();

        $this->assertStringContainsString('<!-- LOKI DEBUGGER: TEMPLATE: ' . $expected . " -->\n", $html);
        $this->assertSame(3, substr_count($html, '-->'));
        $this->assertStringNotContainsString('<script>', $html);
    }

    public static function getUnsafeTemplateFiles(): array
    {
        return [
            ['/tmp/foo--><script>alert(1)</script>', '/tmp/foo-&gt;&lt;script&gt;alert(1)&lt;/script&gt;'],
            ['/tmp/foo---bar', '/tmp/foo-bar'],
            ['/tmp/foo--!>bar', '/tmp/foo-!&gt;bar'],
            ['/tmp/foo-bar', '/tmp/foo-bar'],
        ];
    }

    #[DataProvider('getEmptyHtml')]
    public function testEmptyHtmlIsUntouched(mixed $html): void
    {
        $transport = $this->execute(true, $html, $this->createBlock(self::COMPONENT));

        $this->assertSame($html, $transport->getHtml());
    }

    public static function getEmptyHtml(): array
    {
        return [
            [''],
            [" \n\t "],
            [null],
        ];
    }

    private function createBlock(string $name, string $templateFile = '', ?string $sortOrder = null): Template
    {
        $block = $this->getMockBuilder(Template::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getNameInLayout', 'getTemplateFile'])
            ->getMock();
        $block->method('getNameInLayout')->willReturn($name);
        $block->method('getTemplateFile')->willReturn($templateFile);
        $block->setData('sort_order', $sortOrder);

        return $block;
    }

    private function execute(bool $enabled, mixed $html, DataObject $block): DataObject
    {
        $debuggerGate = $this->createStub(DebuggerGate::class);
        $debuggerGate->method('isEnabled')->willReturn($enabled);

        $xmlConfig = $this->createStub(XmlConfig::class);
        $xmlConfig->method('getComponentDefinitions')->willReturn([self::COMPONENT => []]);

        $directoryList = $this->createStub(DirectoryList::class);
        $directoryList->method('getRoot')->willReturn(self::ROOT);

        $transport = new DataObject(['html' => $html]);
        $event = new Event(['transport' => $transport, 'block' => $block]);

        (new AddBlockHints($debuggerGate, $xmlConfig, $directoryList))->execute(new Observer(['event' => $event]));

        return $transport;
    }
}
