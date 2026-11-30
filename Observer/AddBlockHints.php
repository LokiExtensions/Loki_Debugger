<?php declare(strict_types=1);

namespace Loki\Debugger\Observer;

use Loki\Components\Config\XmlConfig;
use Loki\Debugger\Util\DebuggerGate;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Element\AbstractBlock;

class AddBlockHints implements ObserverInterface
{
    public function __construct(
        private readonly DebuggerGate $debuggerGate,
        private readonly XmlConfig $xmlConfig,
        private readonly DirectoryList $directoryList,
    ) {
    }

    public function execute(Observer $observer): void
    {
        $block = $observer->getEvent()->getBlock();
        if (false === $block instanceof AbstractBlock) {
            return;
        }

        if (false === $this->debuggerGate->isEnabled()) {
            return;
        }

        $blockName = (string)$block->getNameInLayout();
        if (false === $this->isComponent($blockName)) {
            return;
        }

        $transport = $observer->getEvent()->getTransport();
        $html = (string)$transport->getHtml();
        if (trim($html, " \f\n\r\t\v\x00") === '') {
            return;
        }

        $hints = [
            'SORT ORDER: ' . (int)$block->getSortOrder(),
            'BLOCK: ' . $blockName,
            'TEMPLATE: ' . $this->getRelativePath((string)$block->getTemplateFile()),
        ];

        $comments = '';
        foreach ($hints as $hint) {
            $comments .= '<!-- LOKI DEBUGGER: ' . $this->sanitizeComment($hint) . " -->\n";
        }

        $transport->setHtml($comments . $html);
    }

    private function isComponent(string $blockName): bool
    {
        if ($blockName === '') {
            return false;
        }

        return array_key_exists($blockName, $this->xmlConfig->getComponentDefinitions());
    }

    private function getRelativePath(string $path): string
    {
        $root = rtrim($this->directoryList->getRoot(), '/') . '/';
        if (str_starts_with($path, $root)) {
            return substr($path, strlen($root));
        }

        return $path;
    }

    private function sanitizeComment(string $comment): string
    {
        $comment = (string)preg_replace('/-{2,}/', '-', $comment);

        return str_replace(['<', '>'], ['&lt;', '&gt;'], $comment);
    }
}
