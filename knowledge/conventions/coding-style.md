---
type: Convention
title: "Coding style"
description: "PSR-12 and Yii2 style, checked by PHP_CodeSniffer (tools/phpcs.xml), Mago (mago.toml) and Codacy."
tags: [conventions, code, quality]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../tools/phpcs.xml
    title: "Source code"
  - id: c2
    resource: ../../mago.toml
    title: "Source code"
  - id: c3
    resource: ../../.codacy.yml
    title: "Source code"
---

# Rules
- Follow the Yii2 coding style and PSR-12; write clear, commented code.
- PHP rules: [strict typing](/conventions/php/strict-typing.md), [immutability](/conventions/php/immutability.md), [PHP 8 features](/conventions/php/php8-features.md).

# Tools
| Tool | Configuration | Scope |
|---|---|---|
| PHP_CodeSniffer | `tools/phpcs.xml` (ruleset `AsTheDragonFlies`, `PSR12`) | backend, common, console, frontend; excludes vendor, runtime, mail, `web/assets`, `web/img`, `web/music`, `web/offline`, `web/resources` |
| Mago (`carthage-software/mago`) | `mago.toml` (formatter preset `default`, linter, analyzer; `php-version = "8.2.12"`) | `common/`, `frontend/` (tests excluded) |
| PHPStan | `phpstan.neon` | see [static analysis](/conventions/static-analysis.md) |
| Codacy | `.codacy.yml` | Excludes tests, vendor, runtime, `*.sql`, `tools/` and several ES2015 bundles (analyzed by CodeFactor/CodeQL instead) |

> **Note:** PHP_CodeSniffer is not in `composer.json` (install it globally or add it to `require-dev`). Commands: [static analysis runbook](/runbooks/static-analysis.md).
