---
type: Database Table
title: "creature_damage_type table"
description: "Some creatures have vulnerability, resistance, or immunity to certain types of damage. Particular creatures are even resistant or immune to damage from nonmagical attacks (a magical attack is an attack delivered by a spell, a magic item, or another magical source). This table is the link between the “creature” table and the “damage_type” table. Model common\\models\\CreatureDamageType."
tags: [domain, table, creature]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/CreatureDamageType.php
    title: "Source code"
---

# Purpose
Some creatures have vulnerability, resistance, or immunity to certain types of damage. Particular creatures are even resistant or immune to damage from nonmagical attacks (a magical attack is an attack delivered by a spell, a magic item, or another magical source). This table is the link between the “creature” table and the “damage_type” table.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `damage_type_id` 🔑 | `int(10) unsigned` | no | Foreign key to “damage_type” table |
| `is_immune` | `tinyint(1)` | no | Indicates that the monster is immune to this damage type |
| `is_resistant` | `tinyint(1)` | no | Indicates that the monster is resistant to this damage type |
| `is_vulnerable` | `tinyint(1)` | no | Indicates that the monster is vulnerable to this damage type |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureDamageType`](../../../common/models/CreatureDamageType.php)
