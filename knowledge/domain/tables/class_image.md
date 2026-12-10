---
type: Database Table
title: "class_image table"
description: "Table class_image. Model common\\models\\ClassImage."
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
    resource: ../../../common/models/ClassImage.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `class_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `image_id` 🔑 | `int(10) unsigned` | no | Foreign key to “image” table |

# Foreign keys
- `image_id` → [image](/domain/tables/image.md) (`id`) — on delete cascade on update cascade
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassImage`](../../../common/models/ClassImage.php)
