---
type: Database Table
title: "npc table"
description: "Defines the NPC that a player may encounter during a mission. Model common\\models\\Npc."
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
    resource: ../../../common/models/Npc.php
    title: "Source code"
---

# Purpose
Defines the NPC that a player may encounter during a mission.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission” table |
| `type_id` | `int(10) unsigned` | no | Foreign key to “npc_type” table. Defaulted to “Commoner” (id=7) |
| `language_id` | `int(10) unsigned` | no | Foreign key to “language” table. Defaulted to “Common” (id=1) |
| `name` | `varchar(64)` | no | NPC name |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |
| `first_dialog_id` | `int(10) unsigned` | yes | Optional foreign key to “dialog” table |

# Foreign keys
- `type_id` → [npc_type](/domain/tables/npc_type.md) (`id`) — on delete cascade on update cascade
- `mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete cascade on update cascade
- `language_id` → [language](/domain/tables/language.md) (`id`) — on delete cascade on update cascade
- `first_dialog_id` → [dialog](/domain/tables/dialog.md) (`id`) — on delete set null on update cascade

# Referenced by
[action](/domain/tables/action.md), [dialog](/domain/tables/dialog.md)

# Code
- Active Record model: [`common\models\Npc`](../../../common/models/Npc.php)
