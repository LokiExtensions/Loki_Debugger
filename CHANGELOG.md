# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.1] - 28 December 2026
### Fixed
- Always pass store scope to scopeConfig reads

## [1.2.0] - 02 December 2026
### Added
- Hidden opt-in setting `loki_debugger/general/allow_production` to allow the debugger in production mode (still requires the debug setting, Magento_Developer and an allowed developer IP)

### Fixed
- Security: the debugger toolbar was shown to every visitor whenever the module was enabled; it now requires the `loki_components/general/debug` setting, developer mode, an enabled Magento_Developer module and an allowed developer IP
- Security: escape the server dump (XSS) and render it as pretty-printed JSON with limited depth instead of `var_dump()` output
- Security: only add block hints to Loki component blocks, show template paths relative to the Magento root and leave other block output (emails, JSON-LD, inline scripts) untouched
- Security: use attribute escaping in debugger templates
- Rename the global `x-json` Alpine directive to `x-loki-debugger-json` to avoid clashes with other modules
- Declare missing `ext-json`, `ext-pcre` and `magento/module-store` requirements

## [1.1.5] - 30 October 2026
### Fixed
- List registered components in debugger components tab
- Add `trim()` its second argument for PHP 8.6 compatibility

## [1.1.4] - 07 August 2026
### Fixed
- Only show Loki Components to avoid CSP error

## [1.1.3] - 22 April 2026
### Fixed
- Add message to RedirectException

## [1.1.2] - 12 March 2026
### Fixed
- Make position configurable

## [1.1.1] - 13 February 2026
### Fixed
- Move close button to top of toolbar
- Do not escape child blocks
- Prevent JS error when there are no tabs

## [1.1.0] - 12 February 2026
### Added
- Add scrolling within toolbar
- Make tabs of toolbar extensable
- Fix position of debug bar in bottom

### Fixed
- Debugger was never properly set as global component target

## [1.0.11] - 03 February 2026
### Fixed
- Rewrite to composable AbstractComponentContext

## [1.0.10] - 23 January 2026
### Fixed
- Add new GitHub Action workflows
- Copy generic CI/CD files

## [1.0.9] - 21 November 2025
### Fixed
- Convert sort order in HTML hint to 0
- Debug sortOrder
- Update composer keywords
- Update composer keywords
- Update composer keywords

## [1.0.8] - 22 October 2025
### Fixed
- Do not escape `$css()` with `escapeHtmlAttr()` but `escapeHtml()`

## [1.0.7] - 01 October 2025
### Fixed
- Move HTML hints from LokiTheme_LumaComponents to Loki_Debugger
- Update README

## [1.0.6] - 23 September 2025
### Fixed
- Rename loki.script from container to block to allow caching
- Change containers into blocks to allow for caching
- Add `.prevent` modifier to `@click` event handler
- Rename Alpine store checkout to LokiCheckout, components to LokiComponents
- Rename loki-scripts to loki.script

## [1.0.5] - 28 August 2025
### Fixed
- Add CI files

## [1.0.4] - 21 August 2025
### Fixed
- Fix wrong Alpine component name
- Move JSON directive into separate template
- Declare used PHP namespaces
- Document latest version of template
- Add missing `strict_types` declaration

## [1.0.3] - 18 August 2025
### Fixed
- Lower requirements to PHP 8.1

## [1.0.2] - 18 August 2025
### Fixed
- A11Y issues
- Fix a11y tab attributes

## [1.0.1] - 06 August 2025
### Fixed
- Lower PHP requirement to PHP 8.2+

## [1.0.0] - 21 July 2025
### Fixed
- Rename PHP namespace from `Yireo_LokiComponents` to `Loki_Components`
- Update deps with `loki/magento2-components`

## [0.1.0] - 10 July 2025
### Refactor
- Rename `Yireo_LokiComponentsDebugger` to `Loki_Debugger`
- Rename `yireo/magento2-loki-components-debugger` to `loki/magento2-debugger`

## [0.0.7] - 13 May 2025
### Fixed
- Update MODULE.json
- Modules should NOT determine the page layout for reusable handles
- Allow PHP 8.4 in CI

## [0.0.6] - 25 April 2025
### Fixed
- Allow to upgrade to LokiComponents 1.0
- Fix CSP issue with new x-json directive
- Move scripts from "before.body.end" to new "loki-scripts" container

## [0.0.5] - 04 April 2025
### Fixed
- Add keywords to composer.json
- Ignore CICD file in PHPCS
- Add new MODULE.json with meta-information

## [0.0.4] - 11 March 2025
### Fixed
- Add module dependencies

## [0.0.3] - 24 February 2025
### Fixed
- Default target definitions were dropped when cache was refreshed from non-frontend

## [0.0.2] - 22 February 2025
### Fixed
-  Add proper README
-  Replace TODO.md with TODO.json
-  Add CHANGELOG and TODO

## [0.0.1] - 21 January 2025
- Initial release
