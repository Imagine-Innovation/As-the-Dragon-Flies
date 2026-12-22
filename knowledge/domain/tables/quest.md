---
type: Database Table
title: "quest table"
description: "New occurence of a story. Model common\\models\\Quest."
tags: [domain, table, quest]
status: draft
generated: { by: vibe/1.0, at: 2026-12-22T08:27:45+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Quest.php
    title: "Source code"
---

# Purpose
New occurence of a story

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `uuid` | `varchar(64)` | no | UUIDv7, generated for new quests |
| `story_id` | `int(10) unsigned` | no | Foreign key to “story” table |
| `current_chapter_id` | `int(10) unsigned` | yes | Optional foreign key to “chapter” table |
| `current_player_id` | `int(10) unsigned` | yes | Optional foreign key to “player” table |
| `initiator_id` | `int(10) unsigned` | yes | Optional foreign key to “player” table |
| `name` | `varchar(64)` | no | Quest name |
| `description` | `mediumtext` | yes | Description |
| `image` | `varchar(64)` | yes | Image |
| `language` | `varchar(8)` | no | Language |
| `status` | `smallint(5) unsigned` | no | Quest status (waiting, playing, paused, completed, aborted) |
| `created_at` | `int(10) unsigned` | no | Created at |
| `started_at` | `int(10) unsigned` | yes | Started at |
| `completed_at` | `int(11)` | yes | Completed at |

# Foreign keys
- `story_id` → [story](/domain/tables/story.md) (`id`) — on delete cascade on update cascade
- `current_chapter_id` → [chapter](/domain/tables/chapter.md) (`id`) — on delete set null on update cascade
- `current_player_id` → [player](/domain/tables/player.md) (`id`) — on delete set null on update cascade
- `initiator_id` → [player](/domain/tables/player.md) (`id`) — on delete set null on update cascade

# Referenced by
[access_log](/domain/tables/access_log.md), [notification](/domain/tables/notification.md), [player](/domain/tables/player.md), [quest_log](/domain/tables/quest_log.md), [quest_player](/domain/tables/quest_player.md), [quest_progress](/domain/tables/quest_progress.md), [quest_session](/domain/tables/quest_session.md)

# Code
- Active Record model: [`common\models\Quest`](../../../common/models/Quest.php)
