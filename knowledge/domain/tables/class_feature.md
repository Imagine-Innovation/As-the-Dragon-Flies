---
type: Database Table
title: "class_feature table"
description: "Table class_feature. Model common\\models\\ClassFeature."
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
    resource: ../../../common/models/ClassFeature.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `class_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `feature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “feature” table |
| `level_id` 🔑 | `int(10) unsigned` | no | Foreign key to “level” table |
| `cr` | `decimal(7,2)` | yes | Challenge Rating is a numerical value assigned to a creature or non-player character (NPC) to indicate the level of challenge it presents to player characters (PCs) in terms of combat and other encounters. |
| `dice` | `varchar(8)` | yes | Special modifier for bardic features |
| `weapon_dice` | `smallint(5) unsigned` | yes | Number of additionnal weapon dice to be thrown |
| `times_used` | `smallint(5) unsigned` | no | Number of time a feature can be used |
| `spell_level` | `smallint(5) unsigned` | yes | Spell level |

# Foreign keys
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `level_id` → [level](/domain/tables/level.md) (`id`) — on delete cascade on update cascade
- `feature_id` → [feature](/domain/tables/feature.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ClassFeature`](../../../common/models/ClassFeature.php)
