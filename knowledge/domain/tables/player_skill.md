---
type: Database Table
title: "player_skill table"
description: "Make the liink between the player and the skills he is proficient at. Model common\\models\\PlayerSkill."
tags: [domain, table, player]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/PlayerSkill.php
    title: "Source code"
---

# Purpose
Make the liink between the player and the skills he is proficient at

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `skill_id` 🔑 | `int(10) unsigned` | no | Foreign key to “skill” table |
| `is_proficient` | `tinyint(1)` | no | The player is proficient in the skill |
| `bonus` | `smallint(5) unsigned` | no | Skill bonus |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `skill_id` → [skill](/domain/tables/skill.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\PlayerSkill`](../../../common/models/PlayerSkill.php)
