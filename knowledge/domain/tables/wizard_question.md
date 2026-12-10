---
type: Database Table
title: "wizard_question table"
description: "Table of questions with an indicator of the first question for a given attribute. Model common\\models\\WizardQuestion."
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
    resource: ../../../common/models/WizardQuestion.php
    title: "Source code"
---

# Purpose
Table of questions with an indicator of the first question for a given attribute.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `wizard_id` | `int(10) unsigned` | no | Foreign key to “wizard” table |
| `question` | `varchar(255)` | no | Question to be asked |
| `is_first_question` | `tinyint(1)` | no | Indicates that this question is the entry point for a wizard |

# Foreign keys
- `wizard_id` → [wizard](/domain/tables/wizard.md) (`id`) — on delete cascade on update cascade

# Referenced by
[wizard_answer](/domain/tables/wizard_answer.md)

# Code
- Active Record model: [`common\models\WizardQuestion`](../../../common/models/WizardQuestion.php)
