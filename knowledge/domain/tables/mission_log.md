---
type: Database Table
title: "mission_log table"
description: "This table retains a copy of the attributes of the “mission” table as they were at the time of the quest. It is intentionally not linked to the “mission” table so that it can evolve without altering the quest's history. Model common\\models\\MissionLog."
tags: [domain, table, quest]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/MissionLog.php
    title: "Source code"
---

# Purpose
This table retains a copy of the attributes of the “mission” table as they were at the time of the quest. It is intentionally not linked to the “mission” table so that it can evolve without altering the quest's history.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `mission_id` 🔑 | `int(10) unsigned` | no | Primary key |
| `quest_id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Name |
| `image` | `varchar(64)` | yes | Image |
| `description` | `text` | no | Short description |

# Foreign keys
- None

# Referenced by
[quest_log](/domain/tables/quest_log.md)

# Code
- Active Record model: [`common\models\MissionLog`](../../../common/models/MissionLog.php)
