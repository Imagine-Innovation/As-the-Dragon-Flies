---
type: Database Table
title: "action_type_skill table"
description: "Table action_type_skill. Model common\\models\\ActionTypeSkill."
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
    resource: ../../../common/models/ActionTypeSkill.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `action_type_id` 🔑 | `int(11)` | no |  |
| `skill_id` 🔑 | `int(10) unsigned` | no |  |

# Foreign keys
- `skill_id` → [skill](/domain/tables/skill.md) (`id`) — on delete cascade on update cascade
- `action_type_id` → [action_type](/domain/tables/action_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ActionTypeSkill`](../../../common/models/ActionTypeSkill.php)
