---
type: Database Table
title: "user table"
description: "Table user. Model common\\models\\User."
tags: [domain, table, identity]
status: draft
generated: { by: vibe/1.0, at: 2026-12-22T08:27:45+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/User.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `uuid` | `varchar(64)` | no | UUIDv7, generated for new users |
| `username` | `varchar(255)` | no | Username |
| `fullname` | `varchar(64)` | yes | Fullname |
| `language` | `varchar(8)` | no | User language |
| `auth_key` | `varchar(64)` | yes | Auth Key |
| `password_hash` | `varchar(255)` | no | Password hash |
| `password_reset_token` | `varchar(255)` | yes | Password reset token |
| `verification_token` | `varchar(255)` | no | Verification token |
| `email` | `varchar(255)` | no | email |
| `status` | `smallint(5) unsigned` | no | Status |
| `is_admin` | `tinyint(1)` | no | This flag indicates that the user can access the admin part of the application |
| `is_designer` | `tinyint(1)` | no | This flag indicates that the user can access configuration functions of the application |
| `is_player` | `tinyint(1)` | no | This flag indicates that the user can play the game |
| `current_player_id` | `int(10) unsigned` | yes | Optional foreign key to “player” table |
| `created_at` | `int(10) unsigned` | yes | Created at |
| `updated_at` | `int(10) unsigned` | yes | Updated at |

# Foreign keys
- `current_player_id` → [player](/domain/tables/player.md) (`id`) — on delete set null on update cascade

# Referenced by
[access_log](/domain/tables/access_log.md), [player](/domain/tables/player.md)

# Code
- Active Record model: [`common\models\User`](../../../common/models/User.php)
