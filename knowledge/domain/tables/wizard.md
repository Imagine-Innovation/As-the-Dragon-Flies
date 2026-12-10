---
type: Database Table
title: "wizard table"
description: "Table of available Wizards. The principle of a Wizard is to sequence questions and answers to help define a character's race or class. Model common\\models\\Wizard."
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
    resource: ../../../common/models/Wizard.php
    title: "Source code"
---

# Purpose
Table of available Wizards. The principle of a Wizard is to sequence questions and answers to help define a character's race or class.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Wizard |
| `topic` | `varchar(64)` | no | Type of attribute defined by the Wizard (class, race...) |

# Foreign keys
- None

# Referenced by
[wizard_question](/domain/tables/wizard_question.md)

# Code
- Active Record model: [`common\models\Wizard`](../../../common/models/Wizard.php)
