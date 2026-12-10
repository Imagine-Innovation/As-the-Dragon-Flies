---
type: Runbook
title: "Log rotation"
description: "rotate-logs.cmd keeps N numbered versions of a log file (default 5) on Windows."
tags: [runbook, logs]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../rotate-logs.cmd
    title: "Source code"
---

`rotate-logs.cmd <file> [n]` (runs in `C:\temp`): deletes `<file>.n`, shifts `<file>.i` to `<file>.i+1`, renames `<file>` to `<file>.1` and creates an empty `<file>`. Default `n` is 5.

Application logs go to `@runtime/logs/console.log` (see [common](/architecture/common.md)).
