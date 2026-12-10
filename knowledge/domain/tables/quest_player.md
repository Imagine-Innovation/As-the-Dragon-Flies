---
type: Database Table
title: "quest_player table"
description: "Table quest_player. Model common\\models\\QuestPlayer."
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
    resource: ../../../common/models/QuestPlayer.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `quest_id` 🔑 | `int(10) unsigned` | no | Foreign key to “quest” table |
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `player_turn` | `smallint(5) unsigned` | no | Player's turn number during the game phase |
| `onboarded_at` | `int(10) unsigned` | no | Onboarded at |
| `status` | `int(10) unsigned` | no | Player status in the quest |
| `left_at` | `int(10) unsigned` | yes | The player left at |
| `reason` | `varchar(256)` | yes | Reason why the player left |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete cascade on update cascade

# Referenced by
[quest_player_condition](/domain/tables/quest_player_condition.md), [quest_progress](/domain/tables/quest_progress.md)

# Code
- Active Record model: [`common\models\QuestPlayer`](../../../common/models/QuestPlayer.php)
