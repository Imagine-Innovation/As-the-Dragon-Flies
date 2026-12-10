---
type: Database Table
title: "pack table"
description: "Table pack. Model common\\models\\Pack."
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
    resource: ../../../common/models/Pack.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `parent_item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table. The table's record will be the container. |
| `item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table. The table's record will be the content. |
| `quantity` | `smallint(5) unsigned` | no | Quantity contained |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `parent_item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\Pack`](../../../common/models/Pack.php)
