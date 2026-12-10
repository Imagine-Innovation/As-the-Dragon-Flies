---
type: Database Table
title: "access_log table"
description: "This table records all accesses to controller actions to identify misuse, bottlenecks or blockages on the client side. Model common\\models\\AccessLog."
tags: [domain, table, identity]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/AccessLog.php
    title: "Source code"
---

# Purpose
This table records all accesses to controller actions to identify misuse, bottlenecks or blockages on the client side.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `user_id` | `int(10) unsigned` | no | Foreign key to “user” table |
| `access_right_id` | `int(10) unsigned` | yes | Optional Foreign key to “access_right” table |
| `player_id` | `int(10) unsigned` | yes | Optional foreign key to “player” table |
| `quest_id` | `int(10) unsigned` | yes | Optional foreign key to “quest” table |
| `action_at` | `int(10) unsigned` | yes | Action was triggerd at |
| `application` | `varchar(64)` | no | Calling application |
| `ip_address` | `varchar(64)` | yes | IP Address |
| `denied` | `tinyint(1)` | no | Is action denied |
| `reason` | `varchar(255)` | yes | Reason why |

# Foreign keys
- `user_id` → [user](/domain/tables/user.md) (`id`) — on delete cascade on update cascade
- `access_right_id` → [access_right](/domain/tables/access_right.md) (`id`) — on delete cascade on update cascade
- `player_id` → [player](/domain/tables/player.md) (`id`) — on delete set null on update cascade
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete set null on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\AccessLog`](../../../common/models/AccessLog.php)
