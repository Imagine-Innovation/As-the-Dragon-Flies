---
type: Database Table
title: "race_group_image table"
description: "Table race_group_image. Model common\\models\\RaceGroupImage."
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
    resource: ../../../common/models/RaceGroupImage.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `race_group_id` 🔑 | `int(10) unsigned` | no | Foreign key to “race” table |
| `image_id` 🔑 | `int(10) unsigned` | no | Foreign key to “image” table |
| `gender` | `varchar(1)` | no | Gender. Can be “M” for male or “F” for female |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade
- `image_id` → [image](/domain/tables/image.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\RaceGroupImage`](../../../common/models/RaceGroupImage.php)
