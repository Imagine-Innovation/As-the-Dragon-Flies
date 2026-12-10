---
type: Database Table
title: "dialog table"
description: "Manage a dialog between the player and the NPC. Tightly linked with the “reply” table. Model common\\models\\Dialog."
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
    resource: ../../../common/models/Dialog.php
    title: "Source code"
---

# Purpose
Manage a dialog between the player and the NPC. Tightly linked with the “reply” table

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `npc_id` | `int(10) unsigned` | no | Foreign key to “npc” table |
| `text` | `mediumtext` | no | What the NPC says |
| `audio` | `varchar(64)` | yes | Optional text to speech recording |
| `outcome_id` | `int(10) unsigned` | yes | Optional foreign key to “success” table |

# Foreign keys
- `npc_id` → [npc](/domain/tables/npc.md) (`id`) — on delete cascade on update cascade
- `outcome_id` → [outcome](/domain/tables/outcome.md) (`id`) — on delete set null on update cascade

# Referenced by
[npc](/domain/tables/npc.md), [reply](/domain/tables/reply.md)

# Code
- Active Record model: [`common\models\Dialog`](../../../common/models/Dialog.php)
