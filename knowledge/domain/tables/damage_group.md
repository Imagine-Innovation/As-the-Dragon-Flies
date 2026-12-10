---
type: Database Table
title: "damage_group table"
description: "Table damage_group. Model common\\models\\DamageGroup."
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
    resource: ../../../common/models/DamageGroup.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Damage group |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[damage_type](/domain/tables/damage_type.md)

# Code
- Active Record model: [`common\models\DamageGroup`](../../../common/models/DamageGroup.php)
