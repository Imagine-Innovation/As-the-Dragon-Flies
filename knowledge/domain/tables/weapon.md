---
type: Database Table
title: "weapon table"
description: "Your class grants proficiency in certain weapons, reflecting both the class’s focus and the tools you are most likely to use. Whether you favor a longsword or a longbow, your weapon and your ability to wield it effectively can mean the difference between life and death while adventuring. The Weapons table shows the most common weapons used in the fantasy gaming worlds, their price and weight, the damage they deal when they hit, and any special properties they possess. Model common\\models\\Weapon."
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
    resource: ../../../common/models/Weapon.php
    title: "Source code"
---

# Purpose
Your class grants proficiency in certain weapons, reflecting both the class’s focus and the tools you are most likely to use. Whether you favor a longsword or a longbow, your weapon and your ability to wield it effectively can mean the difference between life and death while adventuring. The Weapons table shows the most common weapons used in the fantasy gaming worlds, their price and weight, the damage they deal when they hit, and any special properties they possess.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `item_id` 🔑 | `int(10) unsigned` | no | Primary key synchronized 1:1 with the “item” table |
| `amunition_id` | `int(10) unsigned` | yes | Optional foreign key to weapon ammunition item. Used only when the “need_amunition” flag is set to TRUE. |
| `damage_type_id` | `int(10) unsigned` | yes | Optional foreign key to “damage_type” table |
| `damage_dice` | `varchar(8)` | yes | Roll dice to determine damage |
| `is_melee` | `tinyint(1)` | no | Indicates a melee weapon. A melee weapon is used to attack a target within 5 feet of you |
| `is_ranged` | `tinyint(1)` | no | Indicates a ranged weapon. A ranged weapon is used to attack a target at a distance |
| `is_simple` | `tinyint(1)` | no | Indicates a simple weapon. Most people can use simple weapons with proficiency |
| `is_martial` | `tinyint(1)` | no | Indicates a martial weapon. Most warriors use martial weapons because these weapons put their fighting style and training to best use |
| `need_ammunition` | `tinyint(1)` | no | Flag indicating that the weapon requires ammunition for use |
| `is_finesse` | `tinyint(1)` | no | When making an attack with a finesse weapon, you use your choice of your Strength or Dexterity modifier for the attack and damage rolls. You must use the same modifier for both rolls |
| `is_heavy` | `tinyint(1)` | no | Small creatures have disadvantage on attack rolls with heavy weapons. A heavy weapon’s size and bulk make it too large for a Small creature to use effectively |
| `is_light` | `tinyint(1)` | no | A light weapon is small and easy to handle, making it ideal for use when fighting with two weapons. |
| `is_loading` | `tinyint(1)` | no | Because of the time required to load this weapon, you can fire only one piece of ammunition from it when you use an action, bonus action, or reaction to fire it, regardless of the number of attacks you can normally make |
| `is_range` | `tinyint(1)` | no | A weapon that can be used to make a ranged attack has a range in parentheses after the ammunition or thrown property. The range lists two numbers. The first is the weapon’s normal range in feet, and the second indicates the weapon’s long range. When attacking a target beyond normal range, you have disadvantage on the attack roll. You can’t attack a target beyond the weapon’s long range |
| `range_min` | `smallint(5) unsigned` | yes | Minimum range |
| `range_max` | `smallint(5) unsigned` | yes | Maximum range |
| `is_reach` | `tinyint(1)` | no | This weapon adds 5 feet to your reach when you attack with it, as well as when determining your reach for opportunity attacks with it |
| `is_special` | `tinyint(1)` | no | A weapon with the special property has unusual rules governing its use, explained in the weapon’s description |
| `is_thrown` | `tinyint(1)` | no | If a weapon has the thrown property, you can throw the weapon to make a ranged attack. If the weapon is a melee weapon, you use the same ability modifier for that attack roll and damage roll that you would use for a melee attack with the weapon. For example, if you throw a handaxe, you use your Strength, but if you throw a dagger, you can use either your Strength or your Dexterity, since the dagger has the finesse property |
| `is_two_handed` | `tinyint(1)` | no | This weapon requires two hands when you attack with it |
| `is_versatile` | `tinyint(1)` | no | This weapon can be used with one or two hands |
| `versatile_dice` | `varchar(8)` | yes | Roll dice to determine the damage when the weapon is used with two hands to make a melee attack |

# Foreign keys
- `item_id` → [item](/domain/tables/item.md) (`id`) — on delete cascade on update cascade
- `amunition_id` → [item](/domain/tables/item.md) (`id`) — on delete set null on update cascade
- `damage_type_id` → [damage_type](/domain/tables/damage_type.md) (`id`) — on delete set null on update cascade

# Referenced by
[shape_attack](/domain/tables/shape_attack.md)

# Code
- Active Record model: [`common\models\Weapon`](../../../common/models/Weapon.php)
