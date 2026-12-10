---
type: Database Table
title: "background_item table"
description: "Each background provides a package of starting equipment. Model common\\models\\BackgroundItem."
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
    resource: ../../../common/models/BackgroundItem.php
    title: "Source code"
---

# Purpose
Each background provides a package of starting equipment.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `background_id` | `int(10) unsigned` | no | Foreign key to “background” table |
| `item_id` | `int(10) unsigned` | yes | Optional foreign key to “item” table |
| `category_id` | `int(10) unsigned` | yes | Optional foreign key to “category” table |
| `quantity` | `smallint(5) unsigned` | no | Quantity |
| `funding` | `smallint(5) unsigned` | yes | Initial funding |
| `coin` | `varchar(2)` | yes | Coin |

# Foreign keys
- `background_id` → [background](/domain/tables/background.md) (`id`) — on delete cascade on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `category_id` → [category](/domain/tables/category.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\BackgroundItem`](../../../common/models/BackgroundItem.php)
