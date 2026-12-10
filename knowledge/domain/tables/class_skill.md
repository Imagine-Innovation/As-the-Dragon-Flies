---
type: Database Table
title: "class_skill table"
description: "Table class_skill. Model common\\models\\ClassSkill."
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
    resource: ../../../common/models/ClassSkill.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `class_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `skill_id` 🔑 | `int(10) unsigned` | no | Foreign key to “skill” table |

# Foreign keys
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `skill_id` → [skill](/domain/tables/skill.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassSkill`](../../../common/models/ClassSkill.php)
