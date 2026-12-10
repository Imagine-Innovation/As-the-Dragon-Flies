---
type: Database Table
title: "shape_armor table"
description: "This table contains the creature's standard armor. Model common\\models\\ShapeArmor."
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
    resource: ../../../common/models/ShapeArmor.php
    title: "Source code"
---

# Purpose
This table contains the creature's standard armor..

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `shape_id` 🔑 | `int(10) unsigned` | no | Foreign key to “shape” table |
| `armor_id` 🔑 | `int(10) unsigned` | no | Foreign key to “armor” table |

# Foreign keys
- `shape_id` → [shape](/domain/tables/shape.md) (`id`) — on delete cascade on update cascade
- `armor_id` → [armor](/domain/tables/armor.md) (`item_id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ShapeArmor`](../../../common/models/ShapeArmor.php)
