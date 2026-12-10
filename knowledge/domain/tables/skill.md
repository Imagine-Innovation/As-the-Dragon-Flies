---
type: Database Table
title: "skill table"
description: "Table skill. Model common\\models\\Skill."
tags: [domain, table, rules]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Skill.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `ability_id` | `int(10) unsigned` | no | Foreign key to “ability” table |
| `name` | `varchar(64)` | no | Skill |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action_type_skill](/domain/tables/action_type_skill.md), [background_skill](/domain/tables/background_skill.md), [class_skill](/domain/tables/class_skill.md), [creature_skill](/domain/tables/creature_skill.md), [player_skill](/domain/tables/player_skill.md)

# Code
- Active Record model: [`common\models\Skill`](../../../common/models/Skill.php)
