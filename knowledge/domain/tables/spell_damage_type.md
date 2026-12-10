---
type: Database Table
title: "spell_damage_type table"
description: "Table spell_damage_type. Model common\\models\\SpellDamageType."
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
    resource: ../../../common/models/SpellDamageType.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `spell_id` 🔑 | `int(10) unsigned` | no | Foreign key to “spell” table |
| `damage_type_id` 🔑 | `int(10) unsigned` | no | Foreign key to “damage_type” table |

# Foreign keys
- `spell_id` → [spell](/domain/tables/spell.md) (`id`) — on delete cascade on update cascade
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\SpellDamageType`](../../../common/models/SpellDamageType.php)
