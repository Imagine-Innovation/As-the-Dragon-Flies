---
type: Database Table
title: "mission table"
description: "The mission is both narrative (so it reads like an adventure hook) and structural (so it fits into the story/quest schema). It is designed to be random so that a player can start a new quest from this story without going through the same missions. Model common\\models\\Mission."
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
    resource: ../../../common/models/Mission.php
    title: "Source code"
---

# Purpose
The mission is both narrative (so it reads like an adventure hook) and structural (so it fits into the story/quest schema). It is designed to be random so that a player can start a new quest from this story without going through the same missions.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `chapter_id` | `int(10) unsigned` | no | Foreign key to “chapter” table |
| `name` | `varchar(64)` | no | Mission name |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |

# Foreign keys
- `chapter_id` → [chapter](/domain/tables/chapter.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action](/domain/tables/action.md), [chapter](/domain/tables/chapter.md), [decor](/domain/tables/decor.md), [monster](/domain/tables/monster.md), [npc](/domain/tables/npc.md), [outcome](/domain/tables/outcome.md), [quest_progress](/domain/tables/quest_progress.md)

# Code
- Active Record model: [`common\models\Mission`](../../../common/models/Mission.php)
