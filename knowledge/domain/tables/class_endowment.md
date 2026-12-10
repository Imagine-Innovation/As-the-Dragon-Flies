---
type: Database Table
title: "class_endowment table"
description: "Table class_endowment. Model common\\models\\ClassEndowment."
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
    resource: ../../../common/models/ClassEndowment.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `class_id` | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `choice` | `smallint(5) unsigned` | no | Choice number |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |
| `name` | `varchar(64)` | yes | Name |

# Foreign keys
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade

# Referenced by
[class_equipment](/domain/tables/class_equipment.md)

# Code
- Active Record model: [`common\models\ClassEndowment`](../../../common/models/ClassEndowment.php)
