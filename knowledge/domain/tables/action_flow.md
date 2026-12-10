---
type: Database Table
title: "action_flow table"
description: "Defines the relationship between actions. One action can trigger several others (e.g., successfully completing the action “examine the painting” allows you to perform the actions “take the key hidden behind the painting” and “read the text hidden in the painting”), but an action may require the success or failure of several previous actions (e.g., to perform the action “read the text hidden in the painting,” you must have successfully completed the actions “take the magnifying glass” and “examine the painting”). Model common\\models\\ActionFlow."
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
    resource: ../../../common/models/ActionFlow.php
    title: "Source code"
---

# Purpose
Defines the relationship between actions. One action can trigger several others (e.g., successfully completing the action “examine the painting” allows you to perform the actions “take the key hidden behind the painting” and “read the text hidden in the painting”), but an action may require the success or failure of several previous actions (e.g., to perform the action “read the text hidden in the painting,” you must have successfully completed the actions “take the magnifying glass” and “examine the painting”).

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `previous_action_id` 🔑 | `int(10) unsigned` | no | Foreign key to “action”  table for the previous action |
| `next_action_id` 🔑 | `int(10) unsigned` | no | Foreign key to “action”  table for the next action |
| `status` | `smallint(5) unsigned` | no | Status of the previous action to allow the next one. 2=success, 1=partial, 4=failure, 3=not failed, 5=not succeeded, 7=any status |

# Foreign keys
- `next_action_id` → [action](/domain/tables/action.md) (`id`) — on delete cascade on update cascade
- `previous_action_id` → [action](/domain/tables/action.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ActionFlow`](../../../common/models/ActionFlow.php)
