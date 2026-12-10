---
type: Database Table
title: "player_cart table"
description: "Player's cart to store the list of items ans quantity a player wants to purchase. Model common\\models\\PlayerCart."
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
    resource: ../../../common/models/PlayerCart.php
    title: "Source code"
---

# Purpose
Player's cart to store the list of items ans quantity a player wants to purchase

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `item_id` 🔑 | `int(10) unsigned` | no | Foreign key to “item” table |
| `quantity` | `smallint(5) unsigned` | no | Quantity puchased |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\PlayerCart`](../../../common/models/PlayerCart.php)
