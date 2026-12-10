---
type: Database Table
title: "background table"
description: "Table background. Model common\\models\\Background."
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
    resource: ../../../common/models/Background.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Background |
| `description` | `mediumtext` | yes | Short description |
| `initial_equipment` | `mediumtext` | yes | Package of starting equipment given by the background |
| `languages` | `smallint(5) unsigned` | yes | Number of languages to choose |

# Foreign keys
- None

# Referenced by
[background_attribute](/domain/tables/background_attribute.md), [background_item](/domain/tables/background_item.md), [background_skill](/domain/tables/background_skill.md), [background_trait](/domain/tables/background_trait.md), [player](/domain/tables/player.md)

# Code
- Active Record model: [`common\models\Background`](../../../common/models/Background.php)
