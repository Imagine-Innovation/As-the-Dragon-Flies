---
type: Database Table
title: "movement table"
description: "List of possible movements. Model common\\models\\Movement."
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
    resource: ../../../common/models/Movement.php
    title: "Source code"
---

# Purpose
List of possible movements

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Movement |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[shape_movement](/domain/tables/shape_movement.md)

# Code
- Active Record model: [`common\models\Movement`](../../../common/models/Movement.php)
