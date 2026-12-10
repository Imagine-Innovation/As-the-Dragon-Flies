---
type: Reference
title: "Tech stack"
description: "PHP 8.1–8.5, Yii2 Advanced with Bootstrap 5, MariaDB 10.11, Codeception, PHPStan, Mago; Select2 and custom fonts on the UI side."
tags: [project, stack, composer]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
resource: ../../composer.json
sources:
  - id: c1
    resource: ../../composer.json
    title: "Source code"
  - id: c2
    resource: ../../v03.sql
    title: "Source code"
  - id: c3
    resource: ../../phpstan.neon
    title: "Source code"
  - id: c4
    resource: ../../mago.toml
    title: "Source code"
---

# Platform
| Component | Version | Notes |
|---|---|---|
| PHP | `^8.1` to `^8.5` (composer) | Agents install 8.4; PHPStan targets 8.5 (`phpVersion: 80500`); Mago targets 8.2.12 |
| Yii2 | `yiisoft/yii2 ^2.0`, Advanced Project Template | |
| Database | MariaDB 10.11 (dump `v03.sql`), `utf8mb4_unicode_ci` | MySQL driver (`pdo_mysql`) |
| UI | Bootstrap 5 (`yii2-bootstrap5`), themed by `common/web/css/dragon-lite.css` | [design system](/design-system/index.md) |
| Select inputs | Select2 | [forms](/design-system/components/forms.md) |
| Fonts | Berenika, Glagolitsa, Bastarda | [typography](/design-system/typography.md) |
| Client JS | Pure ES6 shared library, jQuery available through Yii assets | [client JS library](/architecture/client-js-library.md) |

# Composer packages
| Package | Constraint | Purpose |
|---|---|---|
| `php` | `^8.1 || ^8.2 || ^8.3 || ^8.4 || ^8.5` | runtime |
| `yiisoft/yii2` | `^2.0` | runtime |
| `yiisoft/yii2-bootstrap5` | `~2.0.2` | runtime |
| `yiisoft/yii2-symfonymailer` | `~2.0.3` | runtime |
| `yiisoft/yii2-queue` | `^2.3` | runtime |
| `yiisoft/yii2-debug` | `~2.1.0` | dev |
| `yiisoft/yii2-gii` | `~2.2.0` | dev |
| `yiisoft/yii2-faker` | `~2.0.0` | dev |
| `phpunit/phpunit` | `^10.0 || ^11.0` | dev |
| `codeception/codeception` | `^5.0` | dev |
| `codeception/lib-innerbrowser` | `^4.0` | dev |
| `codeception/module-asserts` | `^3.0 || ^1.1` | dev |
| `codeception/module-yii2` | `^1.1` | dev |
| `codeception/module-filesystem` | `^3.0 || ^2.0 || ^1.1` | dev |
| `codeception/verify` | `^3.0 || ^2.2` | dev |
| `symfony/browser-kit` | `^6.0 || ^7.0` | dev |
| `phpstan/phpstan` | `^2.1` | dev |
| `carthage-software/mago` | `^1.5.0` | dev |
| `codeception/module-webdriver` | `^3.2` | dev |

> **Note:** `yiisoft/yii2-queue` is required but no queue component or job was found in the code. `composer.json` still carries the template name `yiisoft/yii2-app-advanced`.
