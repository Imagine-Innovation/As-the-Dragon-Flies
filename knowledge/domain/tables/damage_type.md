---
type: Database Table
title: "damage_type table"
description: "Different attacks, damaging spells, and other harmful effects deal different types of damage. Damage types have no rules of their own, but other rules, such as damage resistance, rely on the types. Model common\\models\\DamageType."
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
    resource: ../../../common/models/DamageType.php
    title: "Source code"
---

# Purpose
Different attacks, damaging spells, and other harmful effects deal different types of damage. Damage types have no rules of their own, but other rules, such as damage resistance, rely on the types.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `group_id` | `int(10) unsigned` | no | Foreign key to “damage_group” table |
| `name` | `varchar(64)` | no | Damage type |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- `group_id` → [damage_group](/domain/tables/damage_group.md) (`id`) — on delete cascade on update cascade

# Referenced by
[creature_damage_type](/domain/tables/creature_damage_type.md), [poison](/domain/tables/poison.md), [shape_attack](/domain/tables/shape_attack.md), [spell_damage_type](/domain/tables/spell_damage_type.md), [trap](/domain/tables/trap.md), [weapon](/domain/tables/weapon.md)

# Code
- Active Record model: [`common\models\DamageType`](../../../common/models/DamageType.php)
