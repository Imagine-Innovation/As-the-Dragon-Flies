---
type: Database Table
title: "passage table"
description: "The passageway can be of different types (door, corridor, gate...). Model common\\models\\Passage."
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
    resource: ../../../common/models/Passage.php
    title: "Source code"
---

# Purpose
The passageway can be of different types (door, corridor, gate...)

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `decor_id` | `int(10) unsigned` | no | Foreign key to “decor” table |
| `to_decor_id` | `int(10) unsigned` | yes | Optional foreign key to “decor” table. Identify destination decor |
| `name` | `varchar(64)` | no | Passage |
| `description` | `mediumtext` | yes | Short description |
| `passage_type` | `smallint(5) unsigned` | no | Passage type: 1=door,2=gate,3=trapdoor,4=archway,5=portcullis,6=secret_passage,7=portal,8=window,9=hatch |
| `openness` | `smallint(5) unsigned` | no | Initial openness state: 0=open,1=ajar,2=closed,3=destroyed |
| `is_locked` | `tinyint(1)` | no | Whether the passage starts locked |
| `image` | `varchar(64)` | yes | Image |

# Foreign keys
- `decor_id` → [decor](/domain/tables/decor.md) (`id`) — on delete cascade on update cascade
- `to_decor_id` → [decor](/domain/tables/decor.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action](/domain/tables/action.md)

# Code
- Active Record model: [`common\models\Passage`](../../../common/models/Passage.php)
