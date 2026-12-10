---
type: Database Table
title: "creature_size table"
description: "Group creatures by size category. Model common\\models\\CreatureSize."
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
    resource: ../../../common/models/CreatureSize.php
    title: "Source code"
---

# Purpose
Group creatures by size category

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Creature size |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[shape](/domain/tables/shape.md)

# Code
- Active Record model: [`common\models\CreatureSize`](../../../common/models/CreatureSize.php)
