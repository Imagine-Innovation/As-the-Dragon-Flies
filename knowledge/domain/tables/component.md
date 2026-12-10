---
type: Database Table
title: "component table"
description: "Table component. Model common\\models\\Component."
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
    resource: ../../../common/models/Component.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `code` | `varchar(4)` | yes | Code |
| `name` | `varchar(64)` | no | Component |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[spell_component](/domain/tables/spell_component.md)

# Code
- Active Record model: [`common\models\Component`](../../../common/models/Component.php)
