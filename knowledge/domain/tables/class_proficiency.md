---
type: Database Table
title: "class_proficiency table"
description: "Table class_proficiency. Model common\\models\\ClassProficiency."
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
    resource: ../../../common/models/ClassProficiency.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `class_id` | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `proficiency_id` | `int(10) unsigned` | no | Foreign key to “proficiency” table |
| `level_id` | `int(10) unsigned` | no | Foreign key to “level” table |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |
| `bonus` | `int(10) unsigned` | yes | Proficiency bonus |
| `dice` | `varchar(8)` | yes | Dice to roll to determine the proficiency bonus for Martial Arts ans Sneak Attack |
| `spell_slot` | `smallint(5) unsigned` | yes | Spell slot |
| `spell_level` | `smallint(5) unsigned` | yes | Spell level |

# Foreign keys
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `level_id` → [level](/domain/tables/level.md) (`id`) — on delete cascade on update cascade
- `proficiency_id` → [proficiency](/domain/tables/proficiency.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassProficiency`](../../../common/models/ClassProficiency.php)
