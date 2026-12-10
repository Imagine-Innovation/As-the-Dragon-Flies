---
type: Database Table
title: "item_type table"
description: "Group objects by major types. Model common\\models\\ItemType."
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
    resource: ../../../common/models/ItemType.php
    title: "Source code"
---

# Purpose
Group objects by major types

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Item type |
| `description` | `mediumtext` | yes | Short description |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |

# Foreign keys
- None

# Referenced by
[item](/domain/tables/item.md)

# Code
- Active Record model: [`common\models\ItemType`](../../../common/models/ItemType.php)
