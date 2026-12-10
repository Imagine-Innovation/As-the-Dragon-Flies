---
type: Database Table
title: "db_monitor table"
description: "Table db_monitor. Model backend\\models\\DbMonitor."
tags: [domain, table, identity]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../backend/models/DbMonitor.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(11)` | no | Primary key |
| `sql_text` | `mediumtext` | no | SQL statement |
| `hash` | `varchar(64)` | no | Hashed identifier of a SQL statement |
| `avg_runtime_ms` | `int(11)` | no | Average runtime (ms) |
| `calls_last_hour` | `int(11)` | no | Calls during the last hour |
| `last_seen` | `bigint(20)` | no | Last seen in pico seconds |

# Foreign keys
- None

# Referenced by
None

# Code
- Active Record model: [`backend\models\DbMonitor`](../../../backend/models/DbMonitor.php)
