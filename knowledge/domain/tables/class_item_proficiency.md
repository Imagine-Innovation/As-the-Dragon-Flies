---
type: Database Table
title: "class_item_proficiency table"
description: "Table of items for which the class has special proficiency. Model common\\models\\ClassItemProficiency."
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
    resource: ../../../common/models/ClassItemProficiency.php
    title: "Source code"
---

# Purpose
Table of items for which the class has special proficiency

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `class_id` | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `category_id` | `int(10) unsigned` | yes | Optional foreign key to “category” table |
| `item_id` | `int(10) unsigned` | yes | Optional foreign key to “item” table |

# Foreign keys
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `category_id` → [category](/domain/tables/category.md) (`id`) — on delete cascade on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassItemProficiency`](../../../common/models/ClassItemProficiency.php)
