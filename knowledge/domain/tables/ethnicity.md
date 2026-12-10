---
type: Database Table
title: "ethnicity table"
description: "Within a single race, there may be several ethnic groups, each with different names. Model common\\models\\Ethnicity."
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
    resource: ../../../common/models/Ethnicity.php
    title: "Source code"
---

# Purpose
Within a single race, there may be several ethnic groups, each with different names

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `race_group_id` | `int(10) unsigned` | no | Foreign key to “race_group” table |
| `name` | `varchar(64)` | no | Ethnicity |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade

# Referenced by
[first_name](/domain/tables/first_name.md), [last_name](/domain/tables/last_name.md)

# Code
- Active Record model: [`common\models\Ethnicity`](../../../common/models/Ethnicity.php)
