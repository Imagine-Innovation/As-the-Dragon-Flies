---
type: Database Table
title: "ability table"
description: "Table ability. Model common\\models\\Ability."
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
    resource: ../../../common/models/Ability.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `code` | `varchar(4)` | no | Ability code (CHA, CON, DEX...) |
| `name` | `varchar(64)` | no | Ability |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[ability_default](/domain/tables/ability_default.md), [class_ability](/domain/tables/class_ability.md), [creature_ability](/domain/tables/creature_ability.md), [creature_saving_throw](/domain/tables/creature_saving_throw.md), [player_ability](/domain/tables/player_ability.md), [poison](/domain/tables/poison.md), [race_ability](/domain/tables/race_ability.md), [skill](/domain/tables/skill.md)

# Code
- Active Record model: [`common\models\Ability`](../../../common/models/Ability.php)
