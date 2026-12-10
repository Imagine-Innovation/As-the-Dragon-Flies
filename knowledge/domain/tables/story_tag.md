---
type: Database Table
title: "story_tag table"
description: "Table story_tag. Model common\\models\\StoryTag."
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
    resource: ../../../common/models/StoryTag.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `story_id` 🔑 | `int(10) unsigned` | no | Foreign key to “story” table |
| `tag_id` 🔑 | `int(10) unsigned` | no | Foreign key to “tag” table |

# Foreign keys
- `story_id` → [story](/domain/tables/story.md) (`id`) — on delete cascade on update cascade
- `tag_id` → [tag](/domain/tables/tag.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\StoryTag`](../../../common/models/StoryTag.php)
