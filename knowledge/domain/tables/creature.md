---
type: Database Table
title: "creature table"
description: "Table creature. Model common\\models\\Creature."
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
    resource: ../../../common/models/Creature.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `type_id` | `int(10) unsigned` | no | Foreign key to “creature_type” table |
| `name` | `varchar(64)` | no | Creature |
| `description` | `mediumtext` | yes | Short description |
| `is_shapechanger` | `tinyint(1)` | no | Indicates that the creature can change shape |
| `hp` | `smallint(5) unsigned` | yes | Hit Points: The average amount of damage a creature can withstand before being defeated. |
| `hit_dice` | `varchar(16)` | yes | The dice roll that determines the damage inflicted by a creature. |
| `cr` | `decimal(3,3)` | no | Challenge Rating. This is a measure of how difficult the creature is to defeat for a party of adventurers. |
| `bonus` | `smallint(5) unsigned` | no | Proficiency bonus determined by the creature’s challenge rating. |
| `xp` | `int(10) unsigned` | no | Experience Points awarded to the party for defeating the creature. |

# Foreign keys
- `type_id` → [creature_type](/domain/tables/creature_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
[creature_ability](/domain/tables/creature_ability.md), [creature_alignment](/domain/tables/creature_alignment.md), [creature_damage_type](/domain/tables/creature_damage_type.md), [creature_immunization](/domain/tables/creature_immunization.md), [creature_saving_throw](/domain/tables/creature_saving_throw.md), [creature_skill](/domain/tables/creature_skill.md), [monster](/domain/tables/monster.md), [shape](/domain/tables/shape.md)

# Code
- Active Record model: [`common\models\Creature`](../../../common/models/Creature.php)
