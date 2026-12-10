---
type: Database Table
title: "creature_immunization table"
description: "Some creatures are immune to certain conditions. This table links table “creature” and table “condition” to define to which condition this monster is immuned. Model common\\models\\CreatureImmunization."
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
    resource: ../../../common/models/CreatureImmunization.php
    title: "Source code"
---

# Purpose
Some creatures are immune to certain conditions. This table links table “creature” and table “condition” to define to which condition this monster is immuned.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `condition_id` 🔑 | `int(10) unsigned` | no | Foreign key to “condition” table |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `condition_id` → [condition](/domain/tables/condition.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureImmunization`](../../../common/models/CreatureImmunization.php)
