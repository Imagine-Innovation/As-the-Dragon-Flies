---
type: Database Table
title: "quest_action table"
description: "Table quest_action. Model common\\models\\QuestAction."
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
    resource: ../../../common/models/QuestAction.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `quest_progress_id` 🔑 | `int(10) unsigned` | no | Foreign key to “quest_progress” table |
| `action_id` 🔑 | `int(10) unsigned` | no | Foreign key to “action” table |
| `status` | `smallint(5) unsigned` | yes | Status of the action |
| `eligible` | `tinyint(1)` | no | Can be used in the following turns |

# Foreign keys
- `quest_progress_id` → [quest_progress](/domain/tables/quest_progress.md) (`id`) — on delete cascade on update cascade
- `action_id` → [action](/domain/tables/action.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\QuestAction`](../../../common/models/QuestAction.php)
