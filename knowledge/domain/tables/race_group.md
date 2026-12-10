---
type: Database Table
title: "race_group table"
description: "Some races have subraces. Members of a subrace have the traits of the parent race in addition to the traits specified for their subrace. Relationships among subraces vary significantly from race to race and world to world. This table contains the parent races. Model common\\models\\RaceGroup."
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
    resource: ../../../common/models/RaceGroup.php
    title: "Source code"
---

# Purpose
Some races have subraces. Members of a subrace have the traits of the parent race in addition to the traits specified for their subrace. Relationships among subraces vary significantly from race to race and world to world. This table contains the parent races.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Race group |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[ability_default](/domain/tables/ability_default.md), [ethnicity](/domain/tables/ethnicity.md), [race](/domain/tables/race.md), [race_group_alignment](/domain/tables/race_group_alignment.md), [race_group_image](/domain/tables/race_group_image.md), [race_group_language](/domain/tables/race_group_language.md)

# Code
- Active Record model: [`common\models\RaceGroup`](../../../common/models/RaceGroup.php)
