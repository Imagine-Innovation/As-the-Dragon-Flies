---
type: Convention
title: "Static analysis (PHPStan level 9)"
description: "All custom classes target PHPStan level 9 compliance, with documented exceptions."
tags: [conventions, phpstan, quality]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
resource: ../../phpstan.neon
---

# Policy
Target **PHPStan Level 9** compliance across all custom classes.

# Exceptions
- If `vendor/bin/phpstan` is not available in the binary path of the environment, perform manual static type checking and type validation against `phpstan.neon`.
- Pre-existing legacy files outside the scope of current changes unless directly touched or requested by the user.

# Commands
See the [static analysis runbook](/runbooks/static-analysis.md).
