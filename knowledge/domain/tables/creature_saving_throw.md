---
type: Database Table
title: "creature_saving_throw table"
description: "When a creature is attacked, it must make a saving throw. This table gives the value of the saving throw according to the required ability. Model common\\models\\CreatureSavingThrow."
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
    resource: ../../../common/models/CreatureSavingThrow.php
    title: "Source code"
---

# Purpose
When a creature is attacked, it must make a saving throw. This table gives the value of the saving throw according to the required ability

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `ability_id` 🔑 | `int(10) unsigned` | no | Foreign key to “ability” table |
| `modifier` | `smallint(5) unsigned` | no | Modifier to apply |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureSavingThrow`](../../../common/models/CreatureSavingThrow.php)
