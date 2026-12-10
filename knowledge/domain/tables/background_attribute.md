---
type: Database Table
title: "background_attribute table"
description: "Table background_attribute. Model common\\models\\BackgroundAttribute."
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
    resource: ../../../common/models/BackgroundAttribute.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `background_id` | `int(10) unsigned` | no | Foreign key to “background” table |
| `attribute_type` | `varchar(64)` | no | Attribute type |
| `name` | `varchar(64)` | yes | Attribute |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- `background_id` → [background](/domain/tables/background.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\BackgroundAttribute`](../../../common/models/BackgroundAttribute.php)
