---
type: Database Table
title: "shape table"
description: "A monster can take many forms. This table specifies the characteristics of each monster shape. Model common\\models\\Shape."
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
    resource: ../../../common/models/Shape.php
    title: "Source code"
---

# Purpose
A monster can take many forms. This table specifies the characteristics of each monster shape

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `size_id` | `int(10) unsigned` | no | Foreign key to “creature_size” table |
| `creature_id` | `int(10) unsigned` | no | Foreign key to “creature” table |
| `name` | `varchar(64)` | no | Creature shape |
| `ac` | `smallint(5) unsigned` | yes | Armor class |
| `languages` | `smallint(5) unsigned` | no | Number of languages the creature can understand and speak if the “can_speak” flag is set to TRUE |
| `can_speak` | `tinyint(1)` | no | Indicates whether the creature can speak or not in this shape |
| `is_telepath` | `tinyint(1)` | no | Indicates that the creature is telepath in that shate |
| `telepathy_range` | `smallint(5) unsigned` | yes | Distance at which the creature can use telepathy (ft.) |
| `passive_perception` | `smallint(5) unsigned` | yes | When you hide, there's a chance someone will notice you even if they aren't searching. To determine whether such a creature notices you, the DM compares your Dexterity (Stealth) check with that creature's passive Wisdom (Perception) score |
| `blindsight` | `smallint(5) unsigned` | yes | A creature with blindsight can perceive its surroundings without relying on sight, within a specific radius |
| `darkvision` | `smallint(5) unsigned` | yes | Within a specified range, a creature with darkvision can see in darkness as if the darkness were dim light, so areas of darkness are only lightly obscured as far as that creature is concerned. However, the creature can’t discern color in darkness, only shades of gray |
| `tremorsense` | `smallint(5) unsigned` | yes | A creature with tremorsense can detect and pinpoint the origin of vibrations within a specific radius, provided that the creature and the source of the vibrations are in contact with the same ground or substance. Tremorsense can't be used to detect flying or incorporeal creatures |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `size_id` → [creature_size](/domain/tables/creature_size.md) (`id`) — on delete cascade on update cascade

# Referenced by
[shape_armor](/domain/tables/shape_armor.md), [shape_attack](/domain/tables/shape_attack.md), [shape_language](/domain/tables/shape_language.md), [shape_movement](/domain/tables/shape_movement.md)

# Code
- Active Record model: [`common\models\Shape`](../../../common/models/Shape.php)
