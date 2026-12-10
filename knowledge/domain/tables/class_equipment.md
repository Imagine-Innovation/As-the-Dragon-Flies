---
type: Database Table
title: "class_equipment table"
description: "Table class_equipment. Model common\\models\\ClassEquipment."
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
    resource: ../../../common/models/ClassEquipment.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `endowment_id` | `int(10) unsigned` | no | Foreign key to “class_endowment” table |
| `item_id` | `int(10) unsigned` | yes | Optional foreign key to “item” table |
| `category_id` | `int(10) unsigned` | yes | Optional foreign key to “category” table |
| `if_proficient` | `tinyint(1)` | no | Can be chosen only if proficient |
| `quantity` | `smallint(5) unsigned` | no | Quantity |

# Foreign keys
- `endowment_id` → [class_endowment](/domain/tables/class_endowment.md) (`id`) — on delete cascade on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `category_id` → [category](/domain/tables/category.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassEquipment`](../../../common/models/ClassEquipment.php)
