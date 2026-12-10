---
type: Database Table
title: "notification table"
description: "Store every notification triggered by an user action. It can be a technical event (e.g. a player is joining the team) or a chat notification. Model common\\models\\Notification."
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
    resource: ../../../common/models/Notification.php
    title: "Source code"
---

# Purpose
Store every notification triggered by an user action. It can be a technical event (e.g. a player is joining the team) or a chat notification

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `initiator_id` | `int(10) unsigned` | no | Foreign key to “player” table. Identifies the initiator of the notification |
| `quest_id` | `int(10) unsigned` | yes | Foreign key to “quest” table |
| `notification_type` | `varchar(64)` | no | Notifcation type |
| `title` | `varchar(4096)` | no | Notification title |
| `message` | `mediumtext` | no | Notification content |
| `created_at` | `int(10) unsigned` | no | When the notification was created |
| `expires_at` | `int(11)` | yes | When the notification expires (optional) |
| `is_private` | `tinyint(1)` | no | Notification is private |
| `payload` | `longtext` | yes |  |

# Foreign keys
- `initiator_id` → [player](/domain/tables/player.md) (`id`) — on delete cascade on update cascade
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\Notification`](../../../common/models/Notification.php)
