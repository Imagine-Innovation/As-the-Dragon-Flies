---
type: Database Table
title: "history table"
description: "Table history. Model common\\models\\History."
tags: [domain, table, identity]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/History.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | History |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- None

# Referenced by
None

# Code
- Active Record model: [`common\models\History`](../../../common/models/History.php)
