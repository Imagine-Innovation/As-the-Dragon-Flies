---
type: Runbook
title: "Run tests"
description: "Commands to run the Codeception and PHPUnit test suites, from the full suite down to a single test method."
tags: [runbook, tests, codeception, phpunit]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
resource: ../../codeception.yml
---

# Codeception
| Scope | Command |
|---|---|
| Full suite (all apps, root `codeception.yml`) | `vendor/bin/codecept run` |
| Common unit tests | `cd common && ../vendor/bin/codecept run unit` |
| Frontend suite | `cd frontend && ../vendor/bin/codecept run` |
| Backend suite | `cd backend && ../vendor/bin/codecept run` |
| Single test class | `vendor/bin/codecept run <path/to/TestClass.php>` |
| Single test method | `vendor/bin/codecept run <path/to/TestClass.php>:<methodName>` |

# Examples
```bash
vendor/bin/codecept run common/tests/unit/models/UserTest.php
vendor/bin/codecept run common/tests/unit/models/UserTest.php:testValidation
```

# Direct PHPUnit execution
| Scope | Command |
|---|---|
| Full suite | `vendor/bin/phpunit` |
| Single test file | `vendor/bin/phpunit tests/unit/SampleTest.php` |
| Filter a test method | `vendor/bin/phpunit --filter testMethodName` |

# Rich text editor check (Playwright)
`verification/verify_clear_format.py` opens `verification/test_editor.html` with Playwright and checks that clearing formats works on scroll blocks and script styles; screenshots and videos go to `verification/`. Requires Python and `playwright`.

> **Note:** from an app folder, the binary is `../vendor/bin/codecept`, not `vendor/bin/codecept`.

# Fallback
If `vendor/bin/codecept` or `vendor/bin/phpunit` are not installed in the environment vendor directory, use PHP CLI or native verification scripts to validate business logic changes.

Test requirements: see [testing conventions](/conventions/testing.md).
