---
type: Database Table
title: "access_count table"
description: "This table is used to count the number of calls to controller actions in order to identify areas requiring attention and optimization. To avoid any referential integrity issues, this table is not linked to any other table. Model common\\models\\AccessCount."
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
    resource: ../../../common/models/AccessCount.php
    title: "Source code"
---

# Purpose
This table is used to count the number of calls to controller actions in order to identify areas requiring attention and optimization. To avoid any referential integrity issues, this table is not linked to any other table.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `application` 🔑 | `varchar(64)` | no | Calling application |
| `route` 🔑 | `varchar(64)` | no | Controller route |
| `action` 🔑 | `varchar(64)` | no | Controller action |
| `calls` | `int(10) unsigned` | no | Calls |
| `last_call` | `int(10) unsigned` | no | Last call |

# Foreign keys
- None

# Referenced by
None

# Code
- Active Record model: [`common\models\AccessCount`](../../../common/models/AccessCount.php)
