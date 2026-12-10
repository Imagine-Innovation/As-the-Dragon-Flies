---
type: Database Table
title: "action table"
description: "Defines a possible action within the mission. This table includes several optional foreign keys to describe the “elements” that may be involved. For example, “use the key to open the door” will affect a passage (the door). Model common\\models\\Action."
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
    resource: ../../../common/models/Action.php
    title: "Source code"
---

# Purpose
Defines a possible action within the mission. This table includes several optional foreign keys to describe the “elements” that may be involved. For example, “use the key to open the door” will affect a passage (the door).

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `mission_id` | `int(10) unsigned` | no | Foreign key to “mission” table |
| `action_type_id` | `int(11)` | yes | Optional foreign key to “action_type” table |
| `passage_id` | `int(10) unsigned` | yes | Optional foreign key to “passage” table. Passage targeted by the action |
| `decor_id` | `int(10) unsigned` | yes | Optional foreign key to “decor” table. Decor element involved in the action |
| `npc_id` | `int(10) unsigned` | yes | Optional foreign key to “npc” table. NPC involved in the action |
| `reply_id` | `int(10) unsigned` | yes | Optional foreign key to “reply” table. First reply the player says |
| `trap_id` | `int(10) unsigned` | yes | Optional foreign key to “trap” table. Trap involved in the action |
| `required_item_id` | `int(10) unsigned` | yes | Optional foreign key to “Item” table. Required item to carry out the action |
| `name` | `varchar(64)` | no | Action to do |
| `description` | `mediumtext` | yes | Short description |
| `dc` | `smallint(5) unsigned` | no | Difficulty Class (DC) |
| `partial_dc` | `smallint(5)` | yes | Optional Difficulty Class (DC) for partial success |
| `is_free` | `tinyint(1)` | no | Is a free action |

# Foreign keys
- `mission_id` → [mission](/domain/tables/mission.md) (`id`) — on delete cascade on update cascade
- `passage_id` → [passage](/domain/tables/passage.md) (`id`) — on delete set null on update cascade
- `reply_id` → [reply](/domain/tables/reply.md) (`id`) — on delete set null on update cascade
- `npc_id` → [npc](/domain/tables/npc.md) (`id`) — on delete set null on update cascade
- `required_item_id` → [item](/domain/tables/item.md) (`id`) — on delete set null on update cascade
- `trap_id` → [trap](/domain/tables/trap.md) (`id`) — on delete set null on update cascade
- `decor_id` → [decor](/domain/tables/decor.md) (`id`) — on delete set null on update cascade
- `action_type_id` → [action_type](/domain/tables/action_type.md) (`id`) — on delete set null on update cascade

# Referenced by
[action_flow](/domain/tables/action_flow.md), [outcome](/domain/tables/outcome.md), [quest_action](/domain/tables/quest_action.md)

# Code
- Active Record model: [`common\models\Action`](../../../common/models/Action.php)
