---
type: Database Table
title: "creature_type table"
description: "A monster’s type speaks to its fundamental nature. Certain spells, magic items, class features, and other effects in the game interact in special ways with creatures of a particular type. For example, an arrow of dragon slayingdeals extra damage not only to dragons but also other creatures of the dragon type, such as dragon turtles and wyverns. Model common\\models\\CreatureType."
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
    resource: ../../../common/models/CreatureType.php
    title: "Source code"
---

# Purpose
A monster’s type speaks to its fundamental nature. Certain spells, magic items, class features, and other effects in the game interact in special ways with creatures of a particular type. For example, an arrow of dragon slayingdeals extra damage not only to dragons but also other creatures of the dragon type, such as dragon turtles and wyverns.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Creature type |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[creature](/domain/tables/creature.md)

# Code
- Active Record model: [`common\models\CreatureType`](../../../common/models/CreatureType.php)
