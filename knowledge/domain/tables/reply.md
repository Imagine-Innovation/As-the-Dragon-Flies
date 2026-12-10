---
type: Database Table
title: "reply table"
description: "In the dialog with the NPC, this table manages the player's part. Model common\\models\\Reply."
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
    resource: ../../../common/models/Reply.php
    title: "Source code"
---

# Purpose
In the dialog with the NPC, this table manages the player's part

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `dialog_id` | `int(10) unsigned` | yes | Optional foreign key to “dialog” table |
| `next_dialog_id` | `int(10) unsigned` | yes | Optional foreign key to “dialog” table |
| `text` | `varchar(255)` | yes | Question |

# Foreign keys
- `dialog_id` → [dialog](/domain/tables/dialog.md) (`id`) — on delete set null on update cascade
- `next_dialog_id` → [dialog](/domain/tables/dialog.md) (`id`) — on delete set null on update cascade

# Referenced by
[action](/domain/tables/action.md)

# Code
- Active Record model: [`common\models\Reply`](../../../common/models/Reply.php)
