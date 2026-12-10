---
type: Database Table
title: "spell_duration table"
description: "Table spell_duration. Model common\\models\\SpellDuration."
tags: [domain, table, rules]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/SpellDuration.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Label of the duration (e.g. “Concentration, up to 1 day”) |
| `duration` | `smallint(5) unsigned` | no | Numeric value of the duration |
| `unit` | `varchar(16)` | no | Unit of the duration (minute, hour, day or round) |
| `minutes` | `int(10) unsigned` | no | Convertion of duration in minutes scale |
| `is_exact` | `tinyint(1)` | no | Indicates that it is an exact duration. If false, means that it is “up to” |
| `is_concentration` | `tinyint(1)` | no | Indicated that is needs concentration |

# Foreign keys
- None

# Referenced by
[spell](/domain/tables/spell.md)

# Code
- Active Record model: [`common\models\SpellDuration`](../../../common/models/SpellDuration.php)
