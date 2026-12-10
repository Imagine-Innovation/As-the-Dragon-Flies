---
type: Domain Model
title: "Domain model"
description: "118 MariaDB tables, one Active Record model each in common/models, grouped into authoring, quest, player, creature, rules and identity domains."
tags: [domain, model]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../common/models/
    title: "Source code"
---

# Domains
| Domain | Tables | Examples |
|---|---|---|
| Users, access rights and system | 7 | `access_count`, `access_log`, `access_right`, `db_monitor`, `history`, `notification`, `user`… |
| Story authoring (campaign content) | 23 | `action`, `action_flow`, `action_type`, `action_type_skill`, `chapter`, `decor`, `dialog`, `image`, `mission`, `npc`, `npc_type`, `outcome`, `passage`, `reply`, `scroll`, `story`, `story_class`, `story_tag`, `tag`, `trap… |
| Quest instances (game sessions) | 10 | `chapter_log`, `mission_log`, `quest`, `quest_action`, `quest_log`, `quest_player`, `quest_player_condition`, `quest_progress`, `quest_session`, `quest_turn`… |
| Player characters | 9 | `player`, `player_ability`, `player_cart`, `player_coin`, `player_item`, `player_language`, `player_skill`, `player_spell`, `player_trait`… |
| Creatures and monsters | 16 | `creature`, `creature_ability`, `creature_alignment`, `creature_damage_type`, `creature_immunization`, `creature_saving_throw`, `creature_size`, `creature_skill`, `creature_type`, `monster`, `movement`, `shape`, `shape_a… |
| Rules compendium (races, classes, items, spells…) | 53 | `ability`, `ability_default`, `alignment`, `armor`, `background`, `background_attribute`, `background_item`, `background_skill`, `background_trait`, `category`, `character_class`, `character_trait`, `class_ability`, `cla… |

Full list: [tables](/domain/tables/). Statuses: [AppStatus](/domain/app-status.md).

# Campaign hierarchy (authoring, backend)
`story` → `chapter` (`chapter_order`) → `mission` → `action` → `reply` (dialogue trees) / `outcome` (XP, items, damage, `next_mission_id` jumps).

# Game session (frontend)
`quest` is a running instance of a `story`; `quest_player` links players, `quest_progress` holds the active mission, `quest_turn` the turn rotation, `quest_log` the history, and `notification` the real-time events ([real-time events](/architecture/real-time-events.md)).

# Player characters
`player` (with equipped slots `head_item_id`, `chest_item_id`, `right_hand_item_id`, `left_hand_item_id`, `back_item_id` → `player_item`) plus `player_ability`, `player_item`, `player_skill`, `player_spell`, `player_coin`, `player_language`, `player_trait`, `player_cart`.

# Core relationships
```mermaid
erDiagram
    item ||--o{ action : ""
    mission ||--o{ action : ""
    reply ||--o{ action : ""
    mission ||--o{ chapter : ""
    story ||--o{ chapter : ""
    chapter ||--o{ mission : ""
    player ||--o{ notification : ""
    quest ||--o{ notification : ""
    action ||--o{ outcome : ""
    item ||--o{ outcome : ""
    mission ||--o{ outcome : ""
    character_class ||--o{ player : ""
    player_item ||--o{ player : ""
    quest ||--o{ player : ""
    race ||--o{ player : ""
    user ||--o{ player : ""
    item ||--o{ player_item : ""
    player ||--o{ player_item : ""
    chapter ||--o{ quest : ""
    player ||--o{ quest : ""
    story ||--o{ quest : ""
    player ||--o{ quest_log : ""
    quest ||--o{ quest_log : ""
    player ||--o{ quest_player : ""
    quest ||--o{ quest_player : ""
    mission ||--o{ quest_progress : ""
    quest ||--o{ quest_progress : ""
    quest_player ||--o{ quest_progress : ""
    player ||--o{ quest_turn : ""
    quest_progress ||--o{ quest_turn : ""
    player ||--o{ user : ""
```

# Roles
`user.is_admin`, `user.is_designer` and `user.is_player` flags drive access, see [access control](/architecture/access-control.md).
