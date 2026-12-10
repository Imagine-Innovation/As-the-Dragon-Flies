---
type: Database Table
title: "scroll table"
description: "Table scroll. Model common\\models\\Scroll."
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
    resource: ../../../common/models/Scroll.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `item_id` 🔑 | `int(10) unsigned` | no | Primary key |
| `language_id` | `int(10) unsigned` | no | Foreign key to “language” table |
| `text` | `mediumtext` | yes | Scroll text |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `language_id` → [language](/domain/tables/language.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\Scroll`](../../../common/models/Scroll.php)
