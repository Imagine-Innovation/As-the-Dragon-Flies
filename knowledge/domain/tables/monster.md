---
type: Database Table
title: "monster table"
description: "Defines the different monsters that a player may encounter during a mission. Model common\\models\\Monster."
tags: [domain, table, creature]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Monster.php
    title: "Source code"
---

# Purpose
Defines the different monsters that a player may encounter during a mission.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission” table |
| `creature_id` | `int(10) unsigned` | no | Foreign key to “creature” table |
| `name` | `varchar(64)` | no | Monster name |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `found` | `smallint(5) unsigned` | no | Percentage chance that the monster will be found |
| `identified` | `smallint(5) unsigned` | no | Percentage chance that the monster will be identified |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\Monster`](../../../common/models/Monster.php)
