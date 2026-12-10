---
type: Database Table
title: "player_spell table"
description: "Table player_spell. Model common\\models\\PlayerSpell."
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
    resource: ../../../common/models/PlayerSpell.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `spell_id` 🔑 | `int(10) unsigned` | no | Foreign key to “spell” table |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `spell_id` → [spell](/domain/tables/spell.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\PlayerSpell`](../../../common/models/PlayerSpell.php)
