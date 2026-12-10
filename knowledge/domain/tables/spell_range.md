---
type: Database Table
title: "spell_range table"
description: "Table spell_range. Model common\\models\\SpellRange."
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
    resource: ../../../common/models/SpellRange.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Spell range |
| `is_self` | `tinyint(1)` | no | Indicates that it applies to the spellcaster |
| `range` | `int(10) unsigned` | yes | Range (ft.) |
| `area_of_effect` | `varchar(64)` | yes | Area of effect |
| `special` | `varchar(64)` | yes | Special feature |

# Foreign keys
- None

# Referenced by
[spell](/domain/tables/spell.md)

# Code
- Active Record model: [`common\models\SpellRange`](../../../common/models/SpellRange.php)
