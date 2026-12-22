---
type: Architecture Note
title: "Console"
description: "Console application: entry point for migrations and cache commands; no custom console commands yet."
tags: [architecture, console]
status: draft
generated: { by: vibe/1.0, at: 2026-12-22T09:08:20+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../console/
    title: "Source code"
---

# Role
Console application (`app-console`). It currently holds **no custom command** (`console/controllers/` and `console/models/` are empty) and is used for the built-in Yii commands: `migrate`, `cache/flush-all`, `serve`.

# Migrations (`console/migrations/`)
| Migration | Effect |
|---|---|
| `m130524_201442_init` | Template: creates `user` |
| `m190124_110200_add_verification_token_column_to_user_table` | Template: adds `user.verification_token` |
| `m261119_120000_drop_quest_session_table` | Drops the unused `quest_session` table |
| `m261120_100000_merge_player_body_into_player` | Moves equipped item slots from `player_body` into `player` |
| `m261222_090000_add_uuid_to_user_table` | Adds and backfills unique, lowercase UUIDv7 values for existing users, then enforces `NOT NULL` and a unique index; rollback preserves pre-existing schema objects |
| `m261222_100000_add_uuid_to_player_table` | Adds and backfills unique, lowercase UUIDv7 values for existing players, then enforces `NOT NULL` and a unique index; rollback preserves pre-existing schema objects |

> **Note:** the database schema is **not** built from migrations: it comes from the SQL dump `v03.sql` (MariaDB 10.11, 118 tables), and migrations only record later changes. See [local setup](/runbooks/local-setup.md) and [migrations](/runbooks/migrations.md).
