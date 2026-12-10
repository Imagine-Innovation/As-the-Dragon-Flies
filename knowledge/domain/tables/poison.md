---
type: Database Table
title: "poison table"
description: "Table poison. Model common\\models\\Poison."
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
    resource: ../../../common/models/Poison.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table |
| `damage_type_id` | `int(10) unsigned` | no | Foreign key to “damage_type” table |
| `ability_id` | `int(10) unsigned` | no | Foreign key to “ability” table |
| `poison_type` | `varchar(64)` | no | Poison type |
| `dc` | `smallint(5) unsigned` | no | Difficulty Class (DC) |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\Poison`](../../../common/models/Poison.php)
