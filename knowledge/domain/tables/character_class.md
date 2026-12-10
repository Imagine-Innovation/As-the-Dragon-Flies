---
type: Database Table
title: "character_class table"
description: "Table character_class. Model common\\models\\CharacterClass."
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
    resource: ../../../common/models/CharacterClass.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Class |
| `description` | `mediumtext` | yes | Short description |
| `hit_die` | `varchar(8)` | no | Hit die |
| `abilities` | `smallint(5) unsigned` | no | Number of abilities |
| `max_skills` | `smallint(5) unsigned` | no | Number of skills for this class |
| `tools` | `smallint(5) unsigned` | no | Number of tools mastered |
| `initial_funding_dice` | `varchar(8)` | no | Initial funding dice |
| `initial_funding_multiplier` | `smallint(5) unsigned` | no | Initial funding multiplier |
| `initial_funding_coin` | `varchar(2)` | no | Initial funding coin |

# Foreign keys
- None

# Referenced by
[ability_default](/domain/tables/ability_default.md), [class_ability](/domain/tables/class_ability.md), [class_endowment](/domain/tables/class_endowment.md), [class_feature](/domain/tables/class_feature.md), [class_image](/domain/tables/class_image.md), [class_item_proficiency](/domain/tables/class_item_proficiency.md), [class_proficiency](/domain/tables/class_proficiency.md), [class_skill](/domain/tables/class_skill.md), [class_spell](/domain/tables/class_spell.md), [player](/domain/tables/player.md), [story_class](/domain/tables/story_class.md), [wizard_answer](/domain/tables/wizard_answer.md)

# Code
- Active Record model: [`common\models\CharacterClass`](../../../common/models/CharacterClass.php)
