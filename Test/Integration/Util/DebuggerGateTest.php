<?php declare(strict_types=1);

namespace Loki\Debugger\Test\Integration\Util;

use Loki\Components\Config\Config;
use Loki\Debugger\Test\Integration\Traits\DeveloperMode;
use Loki\Debugger\Util\DebuggerGate;
use Magento\Developer\Helper\Data as DeveloperHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\State as AppState;
use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Store\Model\ScopeInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class DebuggerGateTest extends TestCase
{
    use DeveloperMode;

    #[DataProvider('getConditions')]
    public function testIsEnabled(
        bool $debug,
        string $mode,
        bool $developerModuleEnabled,
        bool $devAllowed,
        bool $allowProduction,
        bool $expected
    ): void {
        $config = $this->createStub(Config::class);
        $config->method('isDebug')->willReturn($debug);

        $appState = $this->createStub(AppState::class);
        $appState->method('getMode')->willReturn($mode);

        $developerHelper = $this->createStub(DeveloperHelper::class);
        $developerHelper->method('isDevAllowed')->willReturn($devAllowed);

        $moduleManager = $this->createStub(ModuleManager::class);
        $moduleManager->method('isEnabled')->willReturnCallback(
            fn (string $moduleName) => $moduleName === 'Magento_Developer' && $developerModuleEnabled
        );

        $scopeConfig = $this->createStub(ScopeConfigInterface::class);
        $scopeConfig->method('isSetFlag')->willReturnCallback(
            fn (string $path) => $path === DebuggerGate::ALLOW_PRODUCTION_PATH && $allowProduction
        );

        $debuggerGate = ObjectManager::getInstance()->create(DebuggerGate::class, [
            'config' => $config,
            'appState' => $appState,
            'developerHelper' => $developerHelper,
            'moduleManager' => $moduleManager,
            'scopeConfig' => $scopeConfig,
        ]);

        $this->assertSame($expected, $debuggerGate->isEnabled());
    }

    public static function getConditions(): array
    {
        return [
            'all conditions met' => [true, AppState::MODE_DEVELOPER, true, true, false, true],
            'debug disabled' => [false, AppState::MODE_DEVELOPER, true, true, false, false],
            'production mode' => [true, AppState::MODE_PRODUCTION, true, true, false, false],
            'default mode' => [true, AppState::MODE_DEFAULT, true, true, false, false],
            'production mode allowed' => [true, AppState::MODE_PRODUCTION, true, true, true, true],
            'production mode allowed without debug' => [false, AppState::MODE_PRODUCTION, true, true, true, false],
            'production mode allowed with ip not allowed' => [true, AppState::MODE_PRODUCTION, true, false, true, false],
            'developer module disabled' => [true, AppState::MODE_DEVELOPER, false, true, false, false],
            'ip not allowed' => [true, AppState::MODE_DEVELOPER, true, false, false, false],
            'nothing met' => [false, AppState::MODE_PRODUCTION, false, false, false, false],
        ];
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 1, 'store', 'default')]
    public function testIsEnabledWithDebugConfig(): void
    {
        $this->skipWithoutDeveloperMode();
        $this->assertTrue(ObjectManager::getInstance()->create(DebuggerGate::class)->isEnabled());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_components/general/debug', 0, 'store', 'default')]
    public function testIsDisabledWithoutDebugConfig(): void
    {
        $this->assertFalse(ObjectManager::getInstance()->create(DebuggerGate::class)->isEnabled());
    }

    public function testProductionIsNotAllowedByDefault(): void
    {
        $scopeConfig = ObjectManager::getInstance()->get(ScopeConfigInterface::class);
        $this->assertFalse($scopeConfig->isSetFlag(DebuggerGate::ALLOW_PRODUCTION_PATH, ScopeInterface::SCOPE_STORE));
    }
}
