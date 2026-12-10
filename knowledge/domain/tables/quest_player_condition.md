---
type: Database Table
title: "quest_player_condition table"
description: "Tracks the various conditions a player may encounter during a quest. Model common\\models\\QuestPlayerCondition."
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
    resource: ../../../common/models/QuestPlayerCondition.php
    title: "Source code"
---

# Purpose
Tracks the various conditions a player may encounter during a quest

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `quest_id` 🔑 | `int(10) unsigned` | no | Foreign key to “quest” table |
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `condition_id` 🔑 | `int(10) unsigned` | no | Foreign key to “condition” table |
| `rounds_left` | `smallint(5) unsigned` | yes | Number of round left before the condition ends |

# Foreign keys
- `quest_id, player_id` → [quest_player](/domain/tables/quest_player.md) (`quest_id, player_id`) — on delete cascade on update cascade
- `condition_id` → [condition](/domain/tables/condition.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\QuestPlayerCondition`](../../../common/models/QuestPlayerCondition.php)
