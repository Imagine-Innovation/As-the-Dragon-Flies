---
type: Database Table
title: "proficiency table"
description: "Table proficiency. Model common\\models\\Proficiency."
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
    resource: ../../../common/models/Proficiency.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Proficiency |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[class_proficiency](/domain/tables/class_proficiency.md)

# Code
- Active Record model: [`common\models\Proficiency`](../../../common/models/Proficiency.php)
