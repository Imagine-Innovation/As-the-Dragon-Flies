---
type: Database Table
title: "item_category table"
description: "Join table between item and category tables. Used to define which category (one or more) an item belongs to. Model common\\models\\ItemCategory."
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
    resource: ../../../common/models/ItemCategory.php
    title: "Source code"
---

# Purpose
Join table between item and category tables. Used to define which category (one or more) an item belongs to.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table |
| `category_id` 🔑 | `int(10) unsigned` | no | Foreign key to “category” table |
| `is_main` | `tinyint(1)` | no | Is main category |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `category_id` → [category](/domain/tables/category.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ItemCategory`](../../../common/models/ItemCategory.php)
