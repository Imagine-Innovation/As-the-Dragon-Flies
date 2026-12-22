---
type: Database Table
title: "player table"
description: "Main player feature table. Model common\\models\\Player."
tags: [domain, table, player]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Player.php
    title: "Source code"
---

# Purpose
Main player feature table

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `uuid` | `varchar(64)` | no | UUIDv7, generated for new players |
| `class_id` | `int(10) unsigned` | no | Foreign key to “character_class” table |
| `level_id` | `int(10) unsigned` | no | Foreign key to “level” table |
| `user_id` | `int(10) unsigned` | no | Foreign key to “user” table |
| `race_id` | `int(10) unsigned` | no | Foreign key to “race” table |
| `background_id` | `int(10) unsigned` | no | Foreign key to “background” table |
| `alignment_id` | `int(10) unsigned` | yes | Foreign key to “alignment” table |
| `image_id` | `int(10) unsigned` | yes | Foreign key to “image” table. May be empty if no avatar is chosen. |
| `quest_id` | `int(10) unsigned` | yes | Optional foreign key to “quest” table |
| `name` | `varchar(64)` | yes | Character name |
| `history` | `mediumtext` | yes | Player's history |
| `status` | `smallint(5) unsigned` | yes | Status of the player (Deleted=0, Inactive=9, Active=10) |
| `gender` | `enum('C','F','M')` | yes | Gender: C=Child, F=Femelle, M=Male |
| `age` | `smallint(5) unsigned` | yes | Age of the player. Validated regarding the actual race |
| `experience_points` | `smallint(5) unsigned` | no | Experience Points (XP) |
| `hit_points` | `smallint(5) unsigned` | no | Current Hit Points (HP) |
| `max_hit_points` | `smallint(5) unsigned` | no | Maximum Hit Points |
| `armor_class` | `smallint(5) unsigned` | no | Armor Class (AC) |
| `speed` | `int(10) unsigned` | yes | Actual speed |
| `created_at` | `int(10) unsigned` | yes | Creation timestamp |
| `updated_at` | `int(10) unsigned` | yes | Last update timestamp |
| `head_item_id` | `int(10) unsigned` | yes | Optional foreign key to “player_item” table. Item that protect the head |
| `chest_item_id` | `int(10) unsigned` | yes | Optional foreign key to “player_item” table. Item that protect the chest |
| `right_hand_item_id` | `int(10) unsigned` | yes | Optional foreign key to “player_item” table. Item handled in the right hand |
| `left_hand_item_id` | `int(10) unsigned` | yes | Optional foreign key to “player_item” table. Item handled in the left hand |
| `back_item_id` | `int(10) unsigned` | yes | Optional foreign key to “player_item” table. Item carried on the back |

# Foreign keys
- `user_id` → [user](/domain/tables/user.md) (`id`) — on delete cascade on update cascade
- `race_id` → [race](/domain/tables/race.md) (`id`) — on delete cascade on update cascade
- `class_id` → [character_class](/domain/tables/character_class.md) (`id`) — on delete cascade on update cascade
- `alignment_id` → [alignment](/domain/tables/alignment.md) (`id`) — on delete cascade on update cascade
- `background_id` → [background](/domain/tables/background.md) (`id`) — on delete cascade on update cascade
- `level_id` → [level](/domain/tables/level.md) (`id`) — on delete cascade on update cascade
- `image_id` → [image](/domain/tables/image.md) (`id`) — on delete set null on update cascade
- `quest_id` → [quest](/domain/tables/quest.md) (`id`) — on delete set null on update cascade
- `id, head_item_id` → [player_item](/domain/tables/player_item.md) (`player_id, item_id`) — on delete no action on update cascade
- `id, chest_item_id` → [player_item](/domain/tables/player_item.md) (`player_id, item_id`) — on delete no action on update cascade
- `id, right_hand_item_id` → [player_item](/domain/tables/player_item.md) (`player_id, item_id`) — on delete no action on update cascade
- `id, left_hand_item_id` → [player_item](/domain/tables/player_item.md) (`player_id, item_id`) — on delete no action on update cascade
- `id, back_item_id` → [player_item](/domain/tables/player_item.md) (`player_id, item_id`) — on delete no action on update cascade

# Referenced by
[access_log](/domain/tables/access_log.md), [notification](/domain/tables/notification.md), [player_ability](/domain/tables/player_ability.md), [player_cart](/domain/tables/player_cart.md), [player_coin](/domain/tables/player_coin.md), [player_item](/domain/tables/player_item.md), [player_language](/domain/tables/player_language.md), [player_skill](/domain/tables/player_skill.md), [player_spell](/domain/tables/player_spell.md), [player_trait](/domain/tables/player_trait.md), [quest](/domain/tables/quest.md), [quest_log](/domain/tables/quest_log.md), [quest_player](/domain/tables/quest_player.md), [quest_session](/domain/tables/quest_session.md), [quest_turn](/domain/tables/quest_turn.md), [user](/domain/tables/user.md)

# Code
- Active Record model: [`common\models\Player`](../../../common/models/Player.php)
