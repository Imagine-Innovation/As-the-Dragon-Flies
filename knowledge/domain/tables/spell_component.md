---
type: Database Table
title: "spell_component table"
description: "Table spell_component. Model common\\models\\SpellComponent."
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
    resource: ../../../common/models/SpellComponent.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `spell_id` 🔑 | `int(10) unsigned` | no | Foreign key to “spell” table |
| `component_id` 🔑 | `int(10) unsigned` | no | Foreign key to “component” table |
| `material` | `mediumtext` | yes | Short description |

# Foreign keys
- `spell_id` → [spell](/domain/tables/spell.md) (`id`) — on delete cascade on update cascade
- `component_id` → [component](/domain/tables/component.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\SpellComponent`](../../../common/models/SpellComponent.php)
