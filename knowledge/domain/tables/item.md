---
type: Database Table
title: "item table"
description: "The marketplace of a large city teems with buyers and sellers of many sorts: dwarf smiths and elf woodcarvers, halfling farmers and gnome jewelers, not to mention humans of every shape, size, and color drawn from a spectrum of nations and cultures. In the largest cities, almost anything imaginable is offered for sale, from exotic spices and luxurious clothing to wicker baskets and practical swords.  For an adventurer, the availability of armor, weapons, backpacks, rope, and similar goods is of paramount importance, since proper equipment can mean the difference between life and death in a dungeon or the untamed wilds. Model common\\models\\Item."
tags: [domain, table, rules]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/Item.php
    title: "Source code"
---

# Purpose
The marketplace of a large city teems with buyers and sellers of many sorts: dwarf smiths and elf woodcarvers, halfling farmers and gnome jewelers, not to mention humans of every shape, size, and color drawn from a spectrum of nations and cultures. In the largest cities, almost anything imaginable is offered for sale, from exotic spices and luxurious clothing to wicker baskets and practical swords.  For an adventurer, the availability of armor, weapons, backpacks, rope, and similar goods is of paramount importance, since proper equipment can mean the difference between life and death in a dungeon or the untamed wilds.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `item_type_id` | `int(10) unsigned` | no | Foreign key to “item_type” table |
| `name` | `varchar(64)` | no | Item |
| `description` | `mediumtext` | yes | A textual description of the equipment, providing additional details about its appearance, properties, or usage. |
| `image` | `varchar(64)` | yes | Image |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |
| `cost` | `smallint(6)` | yes | Unitary cost of the item |
| `coin` | `varchar(2)` | yes | Currency |
| `quantity` | `smallint(5) unsigned` | no | The number of unit contained in the item |
| `weight` | `decimal(7,2)` | yes | The weight of the equipment item, typically in pounds (lb). This value is important for tracking encumbrance and carrying capacity. |
| `max_load` | `decimal(7,2)` | yes | The maximum load a container can carry (in lbs) |
| `max_volume` | `decimal(7,2)` | yes | Maximum volume a container can hold (in liters) |
| `is_packable` | `tinyint(1)` | no | Indicates that the item can be packed |
| `is_wearable` | `tinyint(1)` | no | Indicates that the item can be worn |
| `is_purchasable` | `tinyint(1)` | no | Indicates that the item can be bought in the shop |

# Foreign keys
- `item_type_id` → [item_type](/domain/tables/item_type.md) (`id`) — on delete cascade on update cascade

# Referenced by
[action](/domain/tables/action.md), [armor](/domain/tables/armor.md), [background_item](/domain/tables/background_item.md), [class_equipment](/domain/tables/class_equipment.md), [class_item_proficiency](/domain/tables/class_item_proficiency.md), [item_category](/domain/tables/item_category.md), [outcome](/domain/tables/outcome.md), [pack](/domain/tables/pack.md), [player_cart](/domain/tables/player_cart.md), [player_item](/domain/tables/player_item.md), [poison](/domain/tables/poison.md), [scroll](/domain/tables/scroll.md), [weapon](/domain/tables/weapon.md)

# Code
- Active Record model: [`common\models\Item`](../../../common/models/Item.php)
