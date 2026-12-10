---
type: Database Table
title: "wizard_answer table"
description: "Table of possible answers for a given question. Defines the next question to be asked or the final race or class. Model common\\models\\WizardAnswer."
tags: [domain, table, authoring]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/WizardAnswer.php
    title: "Source code"
---

# Purpose
Table of possible answers for a given question. Defines the next question to be asked or the final race or class.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `question_id` | `int(10) unsigned` | no | Foreign key to “wizard_question” table |
| `answer` | `varchar(255)` | no | Possible answer |
| `next_question_id` | `int(10) unsigned` | yes | Optional foreign key to “wizard_question” table. Used only id non terminal question. |
| `class_id` | `int(10) unsigned` | yes | Optional foreign key to “character_class” table. Used only when the wizard helps defining a class |
| `race_id` | `int(10) unsigned` | yes | Optional foreign key to “race” table. Used only when the wizard helps defining a race |
| `alignment_id` | `int(10) unsigned` | yes | Optional foreign key to “alignment” table. Used only when the wizard helps defining an alignment |

# Foreign keys
- `question_id` → [wizard_question](/domain/tables/wizard_question.md) (`id`) — on delete cascade on update cascade
- `next_question_id` → [wizard_question](/domain/tables/wizard_question.md) (`id`) — on delete set null on update cascade
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `race_id` → [race](/domain/tables/race.md) (`id`) — on delete cascade on update cascade
- `alignment_id` → [alignment](/domain/tables/alignment.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\WizardAnswer`](../../../common/models/WizardAnswer.php)
