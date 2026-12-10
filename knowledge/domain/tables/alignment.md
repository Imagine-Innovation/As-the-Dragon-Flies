---
type: Database Table
title: "alignment table"
description: "A typical creature in the game world has an alignment, which broadly describes its moral and personal attitudes. Alignment is a combination of two factors: one identifies morality (good, evil, or neutral), and the other describes attitudes toward society and order (lawful, chaotic, or neutral). Thus, nine distinct alignments define the possible combinations. Model common\\models\\Alignment."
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
    resource: ../../../common/models/Alignment.php
    title: "Source code"
---

# Purpose
A typical creature in the game world has an alignment, which broadly describes its moral and personal attitudes. Alignment is a combination of two factors: one identifies morality (good, evil, or neutral), and the other describes attitudes toward society and order (lawful, chaotic, or neutral). Thus, nine distinct alignments define the possible combinations.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `code` | `varchar(4)` | no | Alignment code (“LG” for “Lawful Goog”...) |
| `name` | `varchar(64)` | no | Alignment (e.g., “Chaotic Good”, “Lawful Evil”). You can choose an alignment that you believe represents the common tendencies or cultural norms of that race in your campaign setting. |
| `description` | `mediumtext` | yes | A textual description explaining the suggested alignment and providing context for why members of the race tend to exhibit these traits. |

# Foreign keys
- None

# Referenced by
[creature_alignment](/domain/tables/creature_alignment.md), [player](/domain/tables/player.md), [race_group_alignment](/domain/tables/race_group_alignment.md), [wizard_answer](/domain/tables/wizard_answer.md)

# Code
- Active Record model: [`common\models\Alignment`](../../../common/models/Alignment.php)
