---
type: Database Table
title: "quest_session table"
description: "Stores an ID that identifies the browser tab where the player is logged in and the quest ID. If the same player is connected on 2 different devices or in 2 different browser tabs, it will have 2 entries in this table. Model none."
tags: [domain, table, quest]
status: deprecated
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
---

> **Deprecated:** Not used by the application; dropped by migration `m261119_120000_drop_quest_session_table`. Real-time updates use HTTP long polling, see [ADR-0002](/decisions/0002-http-long-polling.md).

# Purpose
Stores an ID that identifies the browser tab where the player is logged in and the quest ID. If the same player is connected on 2 different devices or in 2 different browser tabs, it will have 2 entries in this table.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `varchar(64)` | no | Primary key |
| `quest_id` | `int(10) unsigned` | yes | Foreign key to “quest” table |
| `player_id` | `int(10) unsigned` | yes | Foreign key to “player” table |
| `client_id` | `varchar(64)` | yes | Connection ID (socket) |
| `last_ts` | `int(10) unsigned` | no | Last time the session was used |

# Foreign keys
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: none found
