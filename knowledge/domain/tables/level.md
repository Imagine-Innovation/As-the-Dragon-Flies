---
type: Database Table
title: "level table"
description: "Table level. Model none."
tags: [domain, table, rules]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Level |
| `xp_min` | `int(10) unsigned` | no | XP min |
| `xp_max` | `int(10) unsigned` | no | XP max |
| `proficiency_bonus` | `smallint(5) unsigned` | no | Proficiency bonus |

# Foreign keys
- None

# Referenced by
[class_feature](/domain/tables/class_feature.md), [class_proficiency](/domain/tables/class_proficiency.md), [player](/domain/tables/player.md)

# Code
- Active Record model: none found
