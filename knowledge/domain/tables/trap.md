---
type: Database Table
title: "trap table"
description: "Each trap specifies the type of damage and the dice to be rolled to determine the amount of damage. A trap can affect a single player or the whole team. Model common\\models\\Trap."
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
    resource: ../../../common/models/Trap.php
    title: "Source code"
---

# Purpose
Each trap specifies the type of damage and the dice to be rolled to determine the amount of damage. A trap can affect a single player or the whole team.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `decor_id` | `int(10) unsigned` | no |  |
| `damage_type_id` | `int(10) unsigned` | no | Foreign key to “damage_type” table |
| `name` | `varchar(64)` | no | Trap |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `damage` | `varchar(8)` | no | Damage dice |
| `is_team_trap` | `tinyint(1)` | no | Indicates that the whole team is trapped |
| `found` | `smallint(5) unsigned` | no | The percentage chance that the trap will be dedected |

# Foreign keys
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete cascade on update cascade
- `decor_id` → [decor](/domain/tables/decor.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action](/domain/tables/action.md)

# Code
- Active Record model: [`common\models\Trap`](../../../common/models/Trap.php)
