---
type: Database Table
title: "feature table"
description: "Table feature. Model common\\models\\Feature."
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
    resource: ../../../common/models/Feature.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Feature |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
[class_feature](/domain/tables/class_feature.md)

# Code
- Active Record model: [`common\models\Feature`](../../../common/models/Feature.php)
