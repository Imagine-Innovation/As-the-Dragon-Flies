---
type: Database Table
title: "creature_ability table"
description: "Creatures have a proficiency bonus, which is incorporated in their stat blocks. The bonus is used in the rules on ability checks, saving throws, and attack rolls. Model common\\models\\CreatureAbility."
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
    resource: ../../../common/models/CreatureAbility.php
    title: "Source code"
---

# Purpose
Creatures have a proficiency bonus, which is incorporated in their stat blocks. The bonus is used in the rules on ability checks, saving throws, and attack rolls.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `ability_id` 🔑 | `int(10) unsigned` | no | Foreign key to “ability” table |
| `score` | `smallint(5) unsigned` | no | Ability score |
| `bonus` | `smallint(5) unsigned` | no | Proficiency bonus |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `ability_id` → [ability](/domain/tables/ability.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureAbility`](../../../common/models/CreatureAbility.php)
