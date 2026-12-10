---
type: Database Table
title: "spell_casting_time table"
description: "Table spell_casting_time. Model common\\models\\SpellCastingTime."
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
    resource: ../../../common/models/SpellCastingTime.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(256)` | no | Spell casting time |
| `duration` | `smallint(5) unsigned` | no | Duration |
| `unit` | `varchar(16)` | no | Unit of duration |
| `minutes` | `int(10) unsigned` | no | Duration (minutes) |
| `modifier` | `varchar(128)` | yes | Modifier |

# Foreign keys
- None

# Referenced by
[spell](/domain/tables/spell.md)

# Code
- Active Record model: [`common\models\SpellCastingTime`](../../../common/models/SpellCastingTime.php)
