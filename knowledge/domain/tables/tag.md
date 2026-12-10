---
type: Database Table
title: "tag table"
description: "Table tag. Model common\\models\\Tag."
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
    resource: ../../../common/models/Tag.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Tag |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[story_tag](/domain/tables/story_tag.md)

# Code
- Active Record model: [`common\models\Tag`](../../../common/models/Tag.php)
