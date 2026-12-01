# `Loki_Debugger`

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki/magento2-debugger)

</div>
<!-- badges.specs.end -->


**This Magento 2 module is an add-on package for adding a debugger toolbar to the `Loki_Components` module.**

## Installation
Install this package via composer:
```bash
composer require --dev loki/magento2-debugger
```

Next, enable this module:
```bash
bin/magento module:enable Loki_Debugger
```

## Usage
The debugger toolbar is only shown (and debugging data is only collected) when all of the following conditions are met:

- The Loki Components debug setting (`loki_components/general/debug`) is enabled;
- Magento is running in developer mode (or the hidden setting `loki_debugger/general/allow_production` is enabled, which is meant for automated tests only);
- The module `Magento_Developer` is enabled and the IP address of the visitor is allowed by the setting **Developer Client Restrictions** (`dev/restrict/allow_ips`).

Note that when `dev/restrict/allow_ips` is empty, all IP addresses are allowed.


## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_Debugger/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_Debugger/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_Debugger/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_Debugger/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiExtensions/Loki_Debugger/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
