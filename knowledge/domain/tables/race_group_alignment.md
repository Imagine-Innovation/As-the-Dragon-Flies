---
type: Database Table
title: "race_group_alignment table"
description: "Table race_group_alignment. Model common\\models\\RaceGroupAlignment."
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
    resource: ../../../common/models/RaceGroupAlignment.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `race_group_id` 🔑 | `int(10) unsigned` | no | Foreign key to “race_group” table |
| `alignment_id` 🔑 | `int(10) unsigned` | no | Foreign key to “alignment” table |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade
- `alignment_id` → [alignment](/domain/tables/alignment.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\RaceGroupAlignment`](../../../common/models/RaceGroupAlignment.php)
