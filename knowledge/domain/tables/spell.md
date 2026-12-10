---
type: Database Table
title: "spell table"
description: "Table spell. Model common\\models\\Spell."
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
    resource: ../../../common/models/Spell.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Spell |
| `description` | `mediumtext` | yes | Detailed description of the spell's effects, including any damage, conditions, or other consequences. |
| `spell_level` | `smallint(5) unsigned` | no | Spell level (between 0 and 9) |
| `school_id` | `int(10) unsigned` | no | Foreign key to “spell_school” table |
| `range_id` | `int(10) unsigned` | no | Foreign key to “spell_range” table |
| `casting_time_id` | `int(10) unsigned` | no | Foreign key to “spell_casting_time” table |
| `duration_id` | `int(10) unsigned` | no | Foreign key to “spell_duration” table |
| `is_ritual` | `tinyint(1)` | no |  |

# Foreign keys
- `school_id` → [spell_school](/domain/tables/spell_school.md) (`id`) — on delete cascade on update cascade
- `range_id` → [spell_range](/domain/tables/spell_range.md) (`id`) — on delete cascade on update cascade
- `casting_time_id` → [spell_casting_time](/domain/tables/spell_casting_time.md) (`id`) — on delete cascade on update cascade
- `duration_id` → [spell_duration](/domain/tables/spell_duration.md) (`id`) — on delete cascade on update cascade

# Referenced by
[class_spell](/domain/tables/class_spell.md), [player_spell](/domain/tables/player_spell.md), [spell_component](/domain/tables/spell_component.md), [spell_damage_type](/domain/tables/spell_damage_type.md), [spell_doc](/domain/tables/spell_doc.md)

# Code
- Active Record model: [`common\models\Spell`](../../../common/models/Spell.php)
