---
type: Database Table
title: "image table"
description: "Links image files to the categories they belong to. Model common\\models\\Image."
tags: [domain, table, authoring]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Image.php
    title: "Source code"
---

# Purpose
Links image files to the categories they belong to

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `file_name` | `varchar(64)` | no | File name of the image file with its extension. File path should not be included |
| `category` | `varchar(64)` | no | Categorize what is represented in the image: a character, an item, a background, a monster... |

# Foreign keys
- None

# Referenced by
[class_image](/domain/tables/class_image.md), [player](/domain/tables/player.md), [race_group_image](/domain/tables/race_group_image.md)

# Code
- Active Record model: [`common\models\Image`](../../../common/models/Image.php)
