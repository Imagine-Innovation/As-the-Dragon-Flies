---
type: Database Table
title: "shape_movement table"
description: "A creature’s speed tells you how far it can move on its turn. For more information on speed, see the Player’s Handbook. All creatures have a walking speed, simply called the creature’s speed. Creatures that have no form of ground-based locomotion have a walking speed of 0 feet. Some creatures have one or more of the following additional movement modes. Model common\\models\\ShapeMovement."
tags: [domain, table, creature]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/ShapeMovement.php
    title: "Source code"
---

# Purpose
A creature’s speed tells you how far it can move on its turn. For more information on speed, see the Player’s Handbook. All creatures have a walking speed, simply called the creature’s speed. Creatures that have no form of ground-based locomotion have a walking speed of 0 feet. Some creatures have one or more of the following additional movement modes.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `shape_id` 🔑 | `int(10) unsigned` | no | Foreign key to “shape” table |
| `movement_id` 🔑 | `int(10) unsigned` | no | Foreign key to “movement” table |
| `speed` | `smallint(5) unsigned` | no | A creature’s speed tells you how far it can move on its turn |
| `can_hover` | `tinyint(1)` | no | Indicates that the creature can hover in this shape |

# Foreign keys
- `shape_id` → [shape](/domain/tables/shape.md) (`id`) — on delete cascade on update cascade
- `movement_id` → [movement](/domain/tables/movement.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ShapeMovement`](../../../common/models/ShapeMovement.php)
