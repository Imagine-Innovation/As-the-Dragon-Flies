---
type: Database Table
title: "spell_school table"
description: "Table spell_school. Model common\\models\\SpellSchool."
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
    resource: ../../../common/models/SpellSchool.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Spell school |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[spell](/domain/tables/spell.md)

# Code
- Active Record model: [`common\models\SpellSchool`](../../../common/models/SpellSchool.php)
