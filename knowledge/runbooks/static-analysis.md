---
type: Runbook
title: "Static analysis"
description: "PHPStan level 9 commands for full, targeted and large analyses."
tags: [runbook, phpstan]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
resource: ../../phpstan.neon
---

| Scope | Command |
|---|---|
| Default (level 9 via root `phpstan.neon`) | `vendor/bin/phpstan analyze` |
| Full analysis | `vendor/bin/phpstan analyze -c phpstan.neon --level=9` |
| Single file / target directory | `vendor/bin/phpstan analyze <path/to/file_or_directory> -c phpstan.neon --level=9 --no-progress` |
| Large sets of files | Add `--memory-limit=1G` |

# Other tools
| Tool | Command |
|---|---|
| Mago lint / format / analyze | `vendor/bin/mago lint`, `vendor/bin/mago fmt`, `vendor/bin/mago analyze` [TO CONFIRM subcommands for the installed version] |
| PHP_CodeSniffer (PSR-12) | `phpcs --standard=tools/phpcs.xml` (not in composer; install separately) |

PHPStan scope (`phpstan.neon`): `components`, `controllers`, `extensions`, `helpers`, `models`, `views`, `widgets` of each app; excludes config, tests, migrations, runtime, vendor.

# Fallback
If `vendor/bin/phpstan` is not available in the binary path of the environment, perform manual static type checking and type validation against `phpstan.neon`.

Policy: see [static analysis conventions](/conventions/static-analysis.md).
