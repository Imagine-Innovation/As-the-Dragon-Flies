---
type: Database Table
title: "story_class table"
description: "A quest may require the presence of different character classes in order to be completed. This table provides a link between the story behind the quest and the classes required to complete it. Model common\\models\\StoryClass."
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
    resource: ../../../common/models/StoryClass.php
    title: "Source code"
---

# Purpose
A quest may require the presence of different character classes in order to be completed. This table provides a link between the story behind the quest and the classes required to complete it.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `story_id` 🔑 | `int(10) unsigned` | no | Foreign key to “story” table |
| `class_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_class” table |

# Foreign keys
- `story_id` → [story](/domain/tables/story.md) (`id`) — on delete cascade on update cascade
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\StoryClass`](../../../common/models/StoryClass.php)
