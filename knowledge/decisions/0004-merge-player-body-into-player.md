---
type: Decision
title: "ADR-0004 Equipped slots stored on player"
description: "The five equipped item slots are player columns referencing player_item."
tags: [decision]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
decision_status: accepted
date: YYYY-MM-DD   # [TO COMPLETE]
sources:
  - id: c1
    resource: ../../console/migrations/m261120_100000_merge_player_body_into_player.php
    title: "Source code"
---

> Reconstructed from the code; rationale to be confirmed by the team.

# Context
Each character has five equipment slots (head, chest, right hand, left hand, back), and an equipped item must be one the character owns.

# Decision
Add `head_item_id`, `chest_item_id`, `right_hand_item_id`, `left_hand_item_id`, `back_item_id` to `player`, each a composite FK `(id, <slot>)` → `player_item (player_id, item_id)` (migration `m261120_100000_merge_player_body_into_player`).

# Consequences
- One less join to read a character's equipment.
- An item can only be equipped if the player owns it.
- See [equipment paperdoll](/architecture/frontend-equipment.md).
