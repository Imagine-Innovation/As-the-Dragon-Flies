---
type: Database Table
title: "quest_log table"
description: "Table quest_log. Model common\\models\\QuestLog."
tags: [domain, table, quest]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/QuestLog.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(11) unsigned` | no | Primary key |
| `quest_id` | `int(10) unsigned` | no | Foreign key to “quest” table |
| `player_id` | `int(10) unsigned` | no | Foreign key to “player” table |
| `chapter_id` | `int(10) unsigned` | no | Foreign key to “chapter_log” table |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission_log” table |
| `round` | `int(11) unsigned` | no | Round |
| `action_name` | `varchar(64)` | no | Action name |
| `action_description` | `text` | yes | Action description |
| `dice_roll` | `varchar(64)` | yes | Dice roll |
| `result` | `text` | yes | Result |
| `description` | `text` | yes | Result description |

# Foreign keys
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete cascade on update cascade
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `chapter_id, quest_id` → [chapter_log](/domain/tables/chapter_log.md) (`chapter_id, quest_id`) — on delete cascade on update cascade
- `mission_id, quest_id` → [mission_log](/domain/tables/mission_log.md) (`mission_id, quest_id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\QuestLog`](../../../common/models/QuestLog.php)
