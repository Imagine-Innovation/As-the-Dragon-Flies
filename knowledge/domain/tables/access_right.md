---
type: Database Table
title: "access_right table"
description: "Defines what a user is and isn't allowed to do according to their profile. Model common\\models\\AccessRight."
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
    resource: ../../../common/models/AccessRight.php
    title: "Source code"
---

# Purpose
Defines what a user is and isn't allowed to do according to their profile

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `application` | `varchar(64)` | no | Calling application |
| `route` | `varchar(64)` | no | Route |
| `action` | `varchar(64)` | no | Action |
| `is_admin` | `tinyint(1)` | no | An admin can access |
| `is_designer` | `tinyint(1)` | no | A designer can can access |
| `is_player` | `tinyint(1)` | no | A player can access |
| `has_player` | `tinyint(1)` | no | A selected player can access |
| `in_quest` | `tinyint(1)` | no | A player involved in a quest can access |

# Foreign keys
- None

# Referenced by
[access_log](/domain/tables/access_log.md)

# Code
- Active Record model: [`common\models\AccessRight`](../../../common/models/AccessRight.php)
