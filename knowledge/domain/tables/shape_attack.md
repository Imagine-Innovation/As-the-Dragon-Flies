---
type: Database Table
title: "shape_attack table"
description: "Table shape_attack. Model common\\models\\ShapeAttack."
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
    resource: ../../../common/models/ShapeAttack.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `weapon_id` | `int(10) unsigned` | no | Foreign key to “weapon” table |
| `shape_id` | `int(10) unsigned` | no | Foreign key to “shape” table |
| `damage_type_id` | `int(10) unsigned` | no | Foreign key to “damage_type” table |
| `name` | `varchar(64)` | no | Attack |
| `description` | `mediumtext` | yes | Short description |
| `bonus` | `smallint(5) unsigned` | no | Attack bonus |
| `damage` | `smallint(5) unsigned` | no | Average hit damage |
| `damage_dice` | `varchar(8)` | yes | Damage dice when hit |
| `additional_damage_dice` | `varchar(8)` | yes | Addtional hit dice when monster has 2 damage in one round |
| `reach` | `smallint(5) unsigned` | yes | Maximum distance to reach a target with a melee weapon (ft.) |
| `range_min` | `smallint(5) unsigned` | yes | Mininum distance to reach a target with a ranged weapon (ft.) |
| `range_max` | `smallint(5) unsigned` | yes | Maximum distance to reach a target with a ranged weapon (ft.) |

# Foreign keys
- `shape_id` → [shape](/domain/tables/shape.md) (`id`) — on delete cascade on update cascade
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete cascade on update cascade
- `weapon_id` → [weapon](/domain/tables/weapon.md) (`item_id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ShapeAttack`](../../../common/models/ShapeAttack.php)
