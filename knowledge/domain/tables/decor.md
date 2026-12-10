---
type: Database Table
title: "decor table"
description: "Table decor. Model common\\models\\Decor."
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
    resource: ../../../common/models/Decor.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission” table |
| `name` | `varchar(64)` | no | Decor |
| `description` | `mediumtext` | yes | Short description |
| `image` | `varchar(64)` | yes | Image |

# Foreign keys
- `mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action](/domain/tables/action.md), [passage](/domain/tables/passage.md), [trap](/domain/tables/trap.md)

# Code
- Active Record model: [`common\models\Decor`](../../../common/models/Decor.php)
