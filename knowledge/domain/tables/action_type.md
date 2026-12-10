---
type: Database Table
title: "action_type table"
description: "Table action_type. Model common\\models\\ActionType."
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
    resource: ../../../common/models/ActionType.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(11)` | no | Primary key |
| `name` | `varchar(64)` | no | Action type |
| `description` | `mediumtext` | yes | Short description |
| `icon` | `varchar(64)` | yes | Icon |

# Foreign keys
- None

# Referenced by
[action](/domain/tables/action.md), [action_type_skill](/domain/tables/action_type_skill.md)

# Code
- Active Record model: [`common\models\ActionType`](../../../common/models/ActionType.php)
