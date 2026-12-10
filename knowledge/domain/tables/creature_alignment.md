---
type: Database Table
title: "creature_alignment table"
description: "A monster’s alignment provides a clue to its disposition and how it behaves in a roleplaying or combat situation. For example, a chaotic evil monster might be difficult to reason with and might attack characters on sight, whereas a neutral monster might be willing to negotiate. See the Player’s Handbook for descriptions of the different alignments. The alignment specified in a monster’s stat block is the default. Feel free to depart from it and change a monster’s alignment to suit the needs of your campaign. If you want a good-aligned green dragon or an evil storm giant, there’s nothing stopping you. Some creatures can have any alignment. In other words, you choose the monster’s alignment. Some monster’s alignment entry indicates a tendency or aversion toward law, chaos, good, or evil. For example, a berserker can be any chaotic alignment (chaotic good, chaotic neutral, or chaotic evil), as befits its wild nature. Many creatures of low intelligence have no comprehension of law or chaos, good or evil. They don’t make moral or ethical choices, but rather act on instinct. These creatures are unaligned, which means they don’t have an alignment. Model common\\models\\CreatureAlignment."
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
    resource: ../../../common/models/CreatureAlignment.php
    title: "Source code"
---

# Purpose
A monster’s alignment provides a clue to its disposition and how it behaves in a roleplaying or combat situation. For example, a chaotic evil monster might be difficult to reason with and might attack characters on sight, whereas a neutral monster might be willing to negotiate. See the Player’s Handbook for descriptions of the different alignments. The alignment specified in a monster’s stat block is the default. Feel free to depart from it and change a monster’s alignment to suit the needs of your campaign. If you want a good-aligned green dragon or an evil storm giant, there’s nothing stopping you. Some creatures can have any alignment. In other words, you choose the monster’s alignment. Some monster’s alignment entry indicates a tendency or aversion toward law, chaos, good, or evil. For example, a berserker can be any chaotic alignment (chaotic good, chaotic neutral, or chaotic evil), as befits its wild nature. Many creatures of low intelligence have no comprehension of law or chaos, good or evil. They don’t make moral or ethical choices, but rather act on instinct. These creatures are unaligned, which means they don’t have an alignment.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `creature_id` 🔑 | `int(10) unsigned` | no | Foreign key to “creature” table |
| `alignment_id` 🔑 | `int(10) unsigned` | no | Foreign key to “alignment” table |
| `random` | `smallint(5) unsigned` | no | Sets the max threshold (between 1 and 100) to determine the monster's alignment. |

# Foreign keys
- `creature_id` → [creature](/domain/tables/creature.md) (`id`) — on delete cascade on update cascade
- `alignment_id` → [alignment](/domain/tables/alignment.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\CreatureAlignment`](../../../common/models/CreatureAlignment.php)
