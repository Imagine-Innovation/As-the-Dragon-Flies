---
type: Database Table
title: "creature_skill table"
description: "Table creature_skill. Model common\\models\\CreatureSkill."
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
    resource: ../../../common/models/CreatureSkill.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `skill_id` 🔑 | `int(10) unsigned` | no | Foreign key to “skill” table |
| `score` | `smallint(5) unsigned` | no | Score |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `skill_id` → [skill](/domain/tables/skill.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureSkill`](../../../common/models/CreatureSkill.php)
