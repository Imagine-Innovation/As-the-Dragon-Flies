---
type: Database Table
title: "npc_type table"
description: "Non-player character (NPC) type definition table. Model common\\models\\NpcType."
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
    resource: ../../../common/models/NpcType.php
    title: "Source code"
---

# Purpose
Non-player character (NPC) type definition table

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | NPC type |
| `description` | `mediumtext` | yes | Short description |
| `hp` | `smallint(5) unsigned` | yes | Hit Points: The average amount of damage a NPC can withstand before being defeated |
| `hit_dice` | `varchar(16)` | yes | The dice roll that determines the damage inflicted by a NPC |
| `cr` | `decimal(3,3)` | no | Challenge Rating. This is a measure of how difficult the NPC is to defeat for a party of adventurers |
| `bonus` | `smallint(5) unsigned` | no | Proficiency bonus determined by the creature’s challenge rating |
| `xp` | `int(10) unsigned` | no | Experience Points awarded to the party for defeating the creature |

# Foreign keys
- None

# Referenced by
[npc](/domain/tables/npc.md)

# Code
- Active Record model: [`common\models\NpcType`](../../../common/models/NpcType.php)
