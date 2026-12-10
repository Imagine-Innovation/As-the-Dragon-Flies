---
type: Database Table
title: "chapter table"
description: "The story is divided into several chapters. This will allow the player to stop a quest at the end of a chapter and resume it at the beginning of the next chapter. Model common\\models\\Chapter."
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
    resource: ../../../common/models/Chapter.php
    title: "Source code"
---

# Purpose
The story is divided into several chapters. This will allow the player to stop a quest at the end of a chapter and resume it at the beginning of the next chapter.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `story_id` | `int(10) unsigned` | no | Foreign key to “story” table |
| `chapter_number` | `smallint(5) unsigned` | no | Chapter number |
| `name` | `varchar(64)` | no | Chapter |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `first_mission_id` | `int(10) unsigned` | yes | Optional foreign key to “mission” table to identify the first mission to complete |

# Foreign keys
- `story_id` → [story](/domain/tables/story.md) (`id`) — on delete cascade on update cascade
- `first_mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete set null on update cascade

# Referenced by
[mission](/domain/tables/mission.md), [quest](/domain/tables/quest.md)

# Code
- Active Record model: [`common\models\Chapter`](../../../common/models/Chapter.php)
