---
type: Database Table
title: "category table"
description: "Defines the different categories to which an item can belong. An item can belong to several categories. Model common\\models\\Category."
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
    resource: ../../../common/models/Category.php
    title: "Source code"
---

# Purpose
Defines the different categories to which an item can belong. An item can belong to several categories.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Category |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[background_item](/domain/tables/background_item.md), [class_equipment](/domain/tables/class_equipment.md), [class_item_proficiency](/domain/tables/class_item_proficiency.md), [item_category](/domain/tables/item_category.md)

# Code
- Active Record model: [`common\models\Category`](../../../common/models/Category.php)
