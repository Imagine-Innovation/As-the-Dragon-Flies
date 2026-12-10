---
type: Database Table
title: "first_name table"
description: "List of first names for a given ethnic group. Model common\\models\\FirstName."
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
    resource: ../../../common/models/FirstName.php
    title: "Source code"
---

# Purpose
List of first names for a given ethnic group

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `ethnicity_id` | `int(10) unsigned` | no | Foreign key to “ethnicity” table |
| `name` | `varchar(64)` | no | First name |
| `gender` | `varchar(1)` | no | Gender |

# Foreign keys
- `ethnicity_id` → [ethnicity](/domain/tables/ethnicity.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\FirstName`](../../../common/models/FirstName.php)
