---
type: Database Table
title: "player_language table"
description: "Make the liink between a player and the languages he can master. Model common\\models\\PlayerLanguage."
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
    resource: ../../../common/models/PlayerLanguage.php
    title: "Source code"
---

# Purpose
Make the liink between a player and the languages he can master

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `player_id` 🔑 | `int(10) unsigned` | no | Foreign key to “player” table |
| `language_id` 🔑 | `int(10) unsigned` | no | Foreign key to “language” table |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `language_id` → [language](/domain/tables/language.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\PlayerLanguage`](../../../common/models/PlayerLanguage.php)
