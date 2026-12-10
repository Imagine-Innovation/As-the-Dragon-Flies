---
type: Database Table
title: "quest_turn table"
description: "Track the actions performed by a player during their turn in a mission. Model common\\models\\QuestTurn."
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
    resource: ../../../common/models/QuestTurn.php
    title: "Source code"
---

# Purpose
Track the actions performed by a player during their turn in a mission

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `player_id` | `int(10) unsigned` | no | Foreign key to “player” table |
| `quest_progress_id` | `int(10) unsigned` | no | Foreign key to “quest_progress” table |
| `sequence` | `smallint(5) unsigned` | no | Turn sequence |
| `status` | `smallint(5) unsigned` | no | Status |
| `started_at` | `int(10) unsigned` | no | Started at |
| `ended_at` | `int(10) unsigned` | yes | Ended at |

# Foreign keys
- `quest_progress_id` → [quest_progress](/domain/tables/quest_progress.md) (`id`) — on delete cascade on update cascade
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\QuestTurn`](../../../common/models/QuestTurn.php)
