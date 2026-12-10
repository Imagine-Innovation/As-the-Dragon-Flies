---
type: Database Table
title: "ability_default table"
description: "Table ability_default. Model common\\models\\AbilityDefault."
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
    resource: ../../../common/models/AbilityDefault.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `race_group_id` 🔑 | `int(10) unsigned` | no | Foreign key to “race_group” table |
| `class_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `ability_id` 🔑 | `int(10) unsigned` | no | Foreign key to “ability” table |
| `score` | `int(11)` | no | Default score |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\AbilityDefault`](../../../common/models/AbilityDefault.php)
