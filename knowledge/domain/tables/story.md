---
type: Database Table
title: "story table"
description: "Quests are created from an adventure. This table is the entry point to a story as it might be defined in a book. Model common\\models\\Story."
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
    resource: ../../../common/models/Story.php
    title: "Source code"
---

# Purpose
Quests are created from an adventure. This table is the entry point to a story as it might be defined in a book.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Story title |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `status` | `smallint(5) unsigned` | no | Status of the story (200=draft, 201=published, 202=archived) |
| `min_level` | `int(10) unsigned` | no | Minimum level required to enter the story |
| `max_level` | `int(10) unsigned` | no | Maximum level required to enter the story |
| `min_players` | `int(10) unsigned` | no | Minimum number of players |
| `max_players` | `int(10) unsigned` | no | Maximum number of players |
| `language` | `varchar(8)` | no | Language |

# Foreign keys
- None

# Referenced by
[chapter](/domain/tables/chapter.md), [quest](/domain/tables/quest.md), [story_class](/domain/tables/story_class.md), [story_tag](/domain/tables/story_tag.md)

# Code
- Active Record model: [`common\models\Story`](../../../common/models/Story.php)
