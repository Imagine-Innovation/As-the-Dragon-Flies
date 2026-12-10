---
type: Database Table
title: "player_item table"
description: "Player's inventory. List of items belonging to the player. Model common\\models\\PlayerItem."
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
    resource: ../../../common/models/PlayerItem.php
    title: "Source code"
---

# Purpose
Player's inventory. List of items belonging to the player

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table |
| `item_name` | `varchar(64)` | no | Item name |
| `item_type` | `varchar(64)` | no | Item type |
| `image` | `varchar(64)` | yes | Image |
| `quantity` | `smallint(5) unsigned` | no | Quantity |
| `is_carrying` | `tinyint(1)` | no | Indicates that the item is currently in the player back bag |
| `is_proficient` | `tinyint(1)` | no | Indicates that the player is proficient with the item |
| `is_two_handed` | `tinyint(1)` | no | This weapon requires two hands when you attack with it |
| `attack_modifier` | `int(10) unsigned` | yes | Score you add to a d20 roll when attempting to attack with a weapon |
| `damage` | `varchar(64)` | yes | Amount of damage you do to the target on a successful hit |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade

# Referenced by
[player](/domain/tables/player.md)

# Code
- Active Record model: [`common\models\PlayerItem`](../../../common/models/PlayerItem.php)
