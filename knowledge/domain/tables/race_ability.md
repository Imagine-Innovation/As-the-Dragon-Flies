---
type: Database Table
title: "race_ability table"
description: "This table provides a link between a race and the abilities it may have. Model common\\models\\RaceAbility."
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
    resource: ../../../common/models/RaceAbility.php
    title: "Source code"
---

# Purpose
This table provides a link between a race and the abilities it may have.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `race_id` 🔑 | `int(10) unsigned` | no | Foreign key to “race” table |
| `ability_id` 🔑 | `int(10) unsigned` | no | Foreign key to “ability” table |
| `bonus` | `smallint(5) unsigned` | no | Ability bonus granted for a race. 0 means, that no bonus is granted. |

# Foreign keys
- `race_id` → [race](/domain/tables/race.md) (`id`) — on delete cascade on update cascade
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\RaceAbility`](../../../common/models/RaceAbility.php)
