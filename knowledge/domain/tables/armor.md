---
type: Database Table
title: "armor table"
description: "Fantasy gaming worlds are a vast tapestry made up of many different cultures, each with its own technology level. For this reason, adventurers have access to a variety of armor types, ranging from leather armor to chain mail to costly plate armor, with several other kinds of armor in between. The Armor table collects the most commonly available types of armor found in the game and separates them into three categories: light armor, medium armor, and heavy armor. Many warriors supplement their armor with a shield. The Armor table shows the cost, weight, and other properties of the common types of armor worn in fantasy gaming worlds. Model common\\models\\Armor."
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
    resource: ../../../common/models/Armor.php
    title: "Source code"
---

# Purpose
Fantasy gaming worlds are a vast tapestry made up of many different cultures, each with its own technology level. For this reason, adventurers have access to a variety of armor types, ranging from leather armor to chain mail to costly plate armor, with several other kinds of armor in between. The Armor table collects the most commonly available types of armor found in the game and separates them into three categories: light armor, medium armor, and heavy armor. Many warriors supplement their armor with a shield. The Armor table shows the cost, weight, and other properties of the common types of armor worn in fantasy gaming worlds.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `item_id` 🔑 | `int(10) unsigned` | no | Primary key synchronized 1:1 with the “item” table |
| `armor_class` | `smallint(5) unsigned` | no | Armor protects its wearer from attacks. The armor (and shield) you wear determines your base Armor Class. |
| `armor_bonus` | `smallint(5) unsigned` | no | Only the shield provides a bonus to the armor class |
| `dex_modifier` | `smallint(5) unsigned` | no | Dex modifier |
| `max_modifier` | `smallint(5) unsigned` | no | Max Dex modifier |
| `strength` | `smallint(5) unsigned` | no | Minimum Strength ability to use this armor |
| `is_disadvantage` | `tinyint(1)` | no | Indicates that the wearer has disadvantage on Dexterity (Stealth) checks |
| `don_delay` | `smallint(5) unsigned` | no | This is the time it takes to put on armor. You benefit from the armor’s AC only if you take the full time to don the suit of armor. |
| `doff_delay` | `smallint(5) unsigned` | no | This is the time it takes to take off armor. If you have help, reduce this time by half. |
| `delay_unit` | `varchar(8)` | no | Delay unit (minute or action) |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade

# Referenced by
[shape_armor](/domain/tables/shape_armor.md)

# Code
- Active Record model: [`common\models\Armor`](../../../common/models/Armor.php)
