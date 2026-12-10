---
type: Database Table
title: "outcome table"
description: "Defines what the player gains when he succeed an action: XP, coins or item. Model common\\models\\Outcome."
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
    resource: ../../../common/models/Outcome.php
    title: "Source code"
---

# Purpose
Defines what the player gains when he succeed an action: XP, coins or item

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `action_id` | `int(10) unsigned` | no | Foreign key to “action” table |
| `next_mission_id` | `int(10) unsigned` | yes | Optional foreign key to “mission” table |
| `item_id` | `int(10) unsigned` | yes | Optional foreign key to “item” table |
| `status` | `smallint(5) unsigned` | no | Outcome status: 2=success, 1=partial, 4=failure, 3=not failed, 5=not succeeded, 7=any status |
| `name` | `varchar(64)` | no | Outcome title |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `gained_gp` | `smallint(5) unsigned` | no | Gained Gold Pieces (GP) when succeeded |
| `gained_xp` | `smallint(5) unsigned` | no | Gained Experience Points (XP) when succeeded |
| `hp_loss_dice` | `varchar(8)` | no | Dice to throw to determine the HP loss when failed |
| `can_replay` | `tinyint(1)` | no | Can be played again |

# Foreign keys
- `action_id` → [action](/domain/tables/action.md) (`id`) — on delete cascade on update cascade
- `next_mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete set null on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete set null on update cascade

# Referenced by
[dialog](/domain/tables/dialog.md)

# Code
- Active Record model: [`common\models\Outcome`](../../../common/models/Outcome.php)
