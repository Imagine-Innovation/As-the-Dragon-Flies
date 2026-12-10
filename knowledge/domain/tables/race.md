---
type: Database Table
title: "race table"
description: "Every character belongs to a race, one of the many intelligent humanoid species in the D&D world. The most common player character races are dwarves, elves, halflings, and humans. Some races also have subraces, such as mountain dwarf or wood elf. Model common\\models\\Race."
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
    resource: ../../../common/models/Race.php
    title: "Source code"
---

# Purpose
Every character belongs to a race, one of the many intelligent humanoid species in the D&D world. The most common player character races are dwarves, elves, halflings, and humans. Some races also have subraces, such as mountain dwarf or wood elf.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `race_group_id` | `int(10) unsigned` | no | Foreign key to “race_group” table |
| `name` | `varchar(64)` | no | Race (e.g., “Human”, “Elf”, “Dwarf”). |
| `description` | `mediumtext` | yes | Short description of the main traits of the race |
| `adult_age` | `smallint(5) unsigned` | no | The age threshold to separate childhood age and adult age |
| `lifespan` | `smallint(5) unsigned` | no | The average lifespan for the race |
| `size` | `varchar(1)` | no | Size code of the race. M=Medium, S=Small |
| `base_height` | `varchar(8)` | yes | Average standard height |
| `height_modifier` | `varchar(8)` | yes | Size + or - modifier |
| `base_weight` | `varchar(8)` | yes | Average standard weight |
| `weight_modifier` | `varchar(8)` | yes | Weight + or - modifier |
| `speed` | `smallint(5) unsigned` | no | The base movement speed of the race in feet (e.g., 30 feet). |
| `darkvision` | `smallint(5) unsigned` | no | Distance a character of this race can see in the dark (ft.) |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade

# Referenced by
[player](/domain/tables/player.md), [race_ability](/domain/tables/race_ability.md), [wizard_answer](/domain/tables/wizard_answer.md)

# Code
- Active Record model: [`common\models\Race`](../../../common/models/Race.php)
