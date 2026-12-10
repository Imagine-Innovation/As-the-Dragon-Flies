---
type: Database Table
title: "quest_progress table"
description: "Records which missions in a quest have been completed and which is currently active. Model common\\models\\QuestProgress."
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
    resource: ../../../common/models/QuestProgress.php
    title: "Source code"
---

# Purpose
Records which missions in a quest have been completed and which is currently active

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission” table |
| `quest_id` | `int(10) unsigned` | no | Foreign key to “quest” table |
| `current_player_id` | `int(10) unsigned` | no | Foreign key to “player” table |
| `description` | `mediumtext` | yes | Short description |
| `status` | `smallint(5) unsigned` | no | Progress status |
| `started_at` | `int(10) unsigned` | yes | Started at |
| `completed_at` | `int(10) unsigned` | yes | Completed at |

# Foreign keys
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete cascade on update cascade
- `mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete cascade on update cascade
- `quest_id, current_player_id` → [quest_player](/domain/tables/quest_player.md) (`quest_id, player_id`) — on delete cascade on update cascade

# Referenced by
[quest_action](/domain/tables/quest_action.md), [quest_turn](/domain/tables/quest_turn.md)

# Code
- Active Record model: [`common\models\QuestProgress`](../../../common/models/QuestProgress.php)
