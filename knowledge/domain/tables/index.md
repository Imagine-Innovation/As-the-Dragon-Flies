# Tables

One concept per table of the MariaDB schema (dump `v03.sql`). 🔑 marks primary key columns.

# Users, access rights and system

* [access_count](access_count.md) - This table is used to count the number of calls to controller actions in order to identify areas requiring attention and optimization. To avoid any referential integrity issues, this table is not linked to any other table
* [access_log](access_log.md) - This table records all accesses to controller actions to identify misuse, bottlenecks or blockages on the client side
* [access_right](access_right.md) - Defines what a user is and isn't allowed to do according to their profile
* [db_monitor](db_monitor.md) - Table db_monitor
* [history](history.md) - Table history
* [notification](notification.md) - Store every notification triggered by an user action. It can be a technical event (e.g. a player is joining the team) or a chat notification
* [user](user.md) - Table user

# Story authoring (campaign content)

* [action](action.md) - Defines a possible action within the mission. This table includes several optional foreign keys to describe the “elements” that may be involved. For example, “use the key to open the door” will affect a passage (the door)
* [action_flow](action_flow.md) - Defines the relationship between actions. One action can trigger several others (e.g., successfully completing the action “examine the painting” allows you to perform the actions “take the key hidden behind the painting” and “read the text hidden in the painting”), but an action may require the success or failure of several previous actions (e.g., to perform the action “read the text hidden in the painting,” you must have successfully completed the actions “take the magnifying glass” and “examine the painting”)
* [action_type](action_type.md) - Table action_type
* [action_type_skill](action_type_skill.md) - Table action_type_skill
* [chapter](chapter.md) - The story is divided into several chapters. This will allow the player to stop a quest at the end of a chapter and resume it at the beginning of the next chapter
* [decor](decor.md) - Table decor
* [dialog](dialog.md) - Manage a dialog between the player and the NPC. Tightly linked with the “reply” table
* [image](image.md) - Links image files to the categories they belong to
* [mission](mission.md) - The mission is both narrative (so it reads like an adventure hook) and structural (so it fits into the story/quest schema). It is designed to be random so that a player can start a new quest from this story without going through the same missions
* [npc](npc.md) - Defines the NPC that a player may encounter during a mission
* [npc_type](npc_type.md) - Non-player character (NPC) type definition table
* [outcome](outcome.md) - Defines what the player gains when he succeed an action: XP, coins or item
* [passage](passage.md) - The passageway can be of different types (door, corridor, gate...)
* [reply](reply.md) - In the dialog with the NPC, this table manages the player's part
* [scroll](scroll.md) - Table scroll
* [story](story.md) - Quests are created from an adventure. This table is the entry point to a story as it might be defined in a book
* [story_class](story_class.md) - A quest may require the presence of different character classes in order to be completed. This table provides a link between the story behind the quest and the classes required to complete it
* [story_tag](story_tag.md) - Table story_tag
* [tag](tag.md) - Table tag
* [trap](trap.md) - Each trap specifies the type of damage and the dice to be rolled to determine the amount of damage. A trap can affect a single player or the whole team
* [wizard](wizard.md) - Table of available Wizards. The principle of a Wizard is to sequence questions and answers to help define a character's race or class
* [wizard_answer](wizard_answer.md) - Table of possible answers for a given question. Defines the next question to be asked or the final race or class
* [wizard_question](wizard_question.md) - Table of questions with an indicator of the first question for a given attribute

# Quest instances (game sessions)

* [chapter_log](chapter_log.md) - This table retains a copy of the attributes of the “chapter” table as they were at the time of the quest. It is intentionally not linked to the “chapter” table so that it can evolve without altering the quest's history
* [mission_log](mission_log.md) - This table retains a copy of the attributes of the “mission” table as they were at the time of the quest. It is intentionally not linked to the “mission” table so that it can evolve without altering the quest's history
* [quest](quest.md) - New occurence of a story
* [quest_action](quest_action.md) - Table quest_action
* [quest_log](quest_log.md) - Table quest_log
* [quest_player](quest_player.md) - Table quest_player
* [quest_player_condition](quest_player_condition.md) - Tracks the various conditions a player may encounter during a quest
* [quest_progress](quest_progress.md) - Records which missions in a quest have been completed and which is currently active
* [quest_session](quest_session.md) - Stores an ID that identifies the browser tab where the player is logged in and the quest ID. If the same player is connected on 2 different devices or in 2 different browser tabs, it will have 2 entries in this table
* [quest_turn](quest_turn.md) - Track the actions performed by a player during their turn in a mission

# Player characters

* [player](player.md) - Main player feature table
* [player_ability](player_ability.md) - Each of a creature's abilities has a score, a number that defines the magnitude of that ability. An ability score is not just a measure of innate capabilities, but also encompasses a creature's training and competence in activities related to that ability. A score of 10 or 11 is the normal human average, but adventurers and many monsters are a cut above average in most abilities. A score of 18 is the highest that a person usually reaches. Adventurers can have scores as high as 20, and monsters and divine beings can have scores as high as 30. Each ability also has a modifier, derived from the score and ranging from -5 (for an ability score of 1) to +10 (for a score of 30). The Ability Scores and Modifiers table notes the ability modifiers for the range of possible ability scores, from 1 to 30
* [player_cart](player_cart.md) - Player's cart to store the list of items ans quantity a player wants to purchase
* [player_coin](player_coin.md) - Defines the palyer's purse
* [player_item](player_item.md) - Player's inventory. List of items belonging to the player
* [player_language](player_language.md) - Make the liink between a player and the languages he can master
* [player_skill](player_skill.md) - Make the liink between the player and the skills he is proficient at
* [player_spell](player_spell.md) - Table player_spell
* [player_trait](player_trait.md) - Table player_trait

# Creatures and monsters

* [creature](creature.md) - Table creature
* [creature_ability](creature_ability.md) - Creatures have a proficiency bonus, which is incorporated in their stat blocks. The bonus is used in the rules on ability checks, saving throws, and attack rolls
* [creature_alignment](creature_alignment.md) - A monster’s alignment provides a clue to its disposition and how it behaves in a roleplaying or combat situation. For example, a chaotic evil monster might be difficult to reason with and might attack characters on sight, whereas a neutral monster might be willing to negotiate. See the Player’s Handbook for descriptions of the different alignments. The alignment specified in a monster’s stat block is the default. Feel free to depart from it and change a monster’s alignment to suit the needs of your campaign. If you want a good-aligned green dragon or an evil storm giant, there’s nothing stopping you. Some creatures can have any alignment. In other words, you choose the monster’s alignment. Some monster’s alignment entry indicates a tendency or aversion toward law, chaos, good, or evil. For example, a berserker can be any chaotic alignment (chaotic good, chaotic neutral, or chaotic evil), as befits its wild nature. Many creatures of low intelligence have no comprehension of law or chaos, good or evil. They don’t make moral or ethical choices, but rather act on instinct. These creatures are unaligned, which means they don’t have an alignment
* [creature_damage_type](creature_damage_type.md) - Some creatures have vulnerability, resistance, or immunity to certain types of damage. Particular creatures are even resistant or immune to damage from nonmagical attacks (a magical attack is an attack delivered by a spell, a magic item, or another magical source). This table is the link between the “creature” table and the “damage_type” table
* [creature_immunization](creature_immunization.md) - Some creatures are immune to certain conditions. This table links table “creature” and table “condition” to define to which condition this monster is immuned
* [creature_saving_throw](creature_saving_throw.md) - When a creature is attacked, it must make a saving throw. This table gives the value of the saving throw according to the required ability
* [creature_size](creature_size.md) - Group creatures by size category
* [creature_skill](creature_skill.md) - Table creature_skill
* [creature_type](creature_type.md) - A monster’s type speaks to its fundamental nature. Certain spells, magic items, class features, and other effects in the game interact in special ways with creatures of a particular type. For example, an arrow of dragon slayingdeals extra damage not only to dragons but also other creatures of the dragon type, such as dragon turtles and wyverns
* [monster](monster.md) - Defines the different monsters that a player may encounter during a mission
* [movement](movement.md) - List of possible movements
* [shape](shape.md) - A monster can take many forms. This table specifies the characteristics of each monster shape
* [shape_armor](shape_armor.md) - This table contains the creature's standard armor
* [shape_attack](shape_attack.md) - Table shape_attack
* [shape_language](shape_language.md) - Sometimes a monster can understand a language but can't speak it, and this is noted in its entry
* [shape_movement](shape_movement.md) - A creature’s speed tells you how far it can move on its turn. For more information on speed, see the Player’s Handbook. All creatures have a walking speed, simply called the creature’s speed. Creatures that have no form of ground-based locomotion have a walking speed of 0 feet. Some creatures have one or more of the following additional movement modes

# Rules compendium (races, classes, items, spells…)

* [ability](ability.md) - Table ability
* [ability_default](ability_default.md) - Table ability_default
* [alignment](alignment.md) - A typical creature in the game world has an alignment, which broadly describes its moral and personal attitudes. Alignment is a combination of two factors: one identifies morality (good, evil, or neutral), and the other describes attitudes toward society and order (lawful, chaotic, or neutral). Thus, nine distinct alignments define the possible combinations
* [armor](armor.md) - Fantasy gaming worlds are a vast tapestry made up of many different cultures, each with its own technology level. For this reason, adventurers have access to a variety of armor types, ranging from leather armor to chain mail to costly plate armor, with several other kinds of armor in between. The Armor table collects the most commonly available types of armor found in the game and separates them into three categories: light armor, medium armor, and heavy armor. Many warriors supplement their armor with a shield. The Armor table shows the cost, weight, and other properties of the common types of armor worn in fantasy gaming worlds
* [background](background.md) - Table background
* [background_attribute](background_attribute.md) - Table background_attribute
* [background_item](background_item.md) - Each background provides a package of starting equipment
* [background_skill](background_skill.md) - Table background_skill
* [background_trait](background_trait.md) - Table background_trait
* [category](category.md) - Defines the different categories to which an item can belong. An item can belong to several categories
* [character_class](character_class.md) - Table character_class
* [character_trait](character_trait.md) - Table character_trait
* [class_ability](class_ability.md) - Table class_ability
* [class_endowment](class_endowment.md) - Table class_endowment
* [class_equipment](class_equipment.md) - Table class_equipment
* [class_feature](class_feature.md) - Table class_feature
* [class_image](class_image.md) - Table class_image
* [class_item_proficiency](class_item_proficiency.md) - Table of items for which the class has special proficiency
* [class_proficiency](class_proficiency.md) - Table class_proficiency
* [class_skill](class_skill.md) - Table class_skill
* [class_spell](class_spell.md) - Table class_spell
* [component](component.md) - Table component
* [condition](condition.md) - Conditions alter a creature's capabilities in a variety of ways and can arise as a result of a spell, a class feature, a monster's attack, or other effect. Most conditions, such as blinded, are impairments, but a few, such as invisible, can be advantageous. A condition lasts either until it is countered (the prone condition is countered by standing up, for example) or for a duration specified by the effect that imposed the condition. If multiple effects impose the same condition on a creature, each instance of the condition has its own duration, but the condition's effects don't get worse. A creature either has a condition or doesn't. This table specifies what happens to a creature while it is subjected to a condition
* [damage_group](damage_group.md) - Table damage_group
* [damage_type](damage_type.md) - Different attacks, damaging spells, and other harmful effects deal different types of damage. Damage types have no rules of their own, but other rules, such as damage resistance, rely on the types
* [ethnicity](ethnicity.md) - Within a single race, there may be several ethnic groups, each with different names
* [feature](feature.md) - Table feature
* [first_name](first_name.md) - List of first names for a given ethnic group
* [item](item.md) - The marketplace of a large city teems with buyers and sellers of many sorts: dwarf smiths and elf woodcarvers, halfling farmers and gnome jewelers, not to mention humans of every shape, size, and color drawn from a spectrum of nations and cultures. In the largest cities, almost anything imaginable is offered for sale, from exotic spices and luxurious clothing to wicker baskets and practical swords.  For an adventurer, the availability of armor, weapons, backpacks, rope, and similar goods is of paramount importance, since proper equipment can mean the difference between life and death in a dungeon or the untamed wilds
* [item_category](item_category.md) - Join table between item and category tables. Used to define which category (one or more) an item belongs to
* [item_type](item_type.md) - Group objects by major types
* [language](language.md) - Your race indicates the languages your character can speak by default, and your background might give you access to one or more additional languages of your choice. Note these languages on your character sheet. Some of these languages are actually families of languages with many dialects. For example, the Primordial language includes the Auran, Aquan, Ignan, and Terran dialects, one for each of the four elemental planes. Creatures that speak different dialects of the same language can communicate with one another
* [last_name](last_name.md) - List of Last names for a given ethnic group
* [level](level.md) - Table level
* [pack](pack.md) - Table pack
* [poison](poison.md) - Table poison
* [proficiency](proficiency.md) - Table proficiency
* [race](race.md) - Every character belongs to a race, one of the many intelligent humanoid species in the D&D world. The most common player character races are dwarves, elves, halflings, and humans. Some races also have subraces, such as mountain dwarf or wood elf
* [race_ability](race_ability.md) - This table provides a link between a race and the abilities it may have
* [race_group](race_group.md) - Some races have subraces. Members of a subrace have the traits of the parent race in addition to the traits specified for their subrace. Relationships among subraces vary significantly from race to race and world to world. This table contains the parent races
* [race_group_alignment](race_group_alignment.md) - Table race_group_alignment
* [race_group_image](race_group_image.md) - Table race_group_image
* [race_group_language](race_group_language.md) - List of languages spoken by a given race group
* [skill](skill.md) - Table skill
* [spell](spell.md) - Table spell
* [spell_casting_time](spell_casting_time.md) - Table spell_casting_time
* [spell_component](spell_component.md) - Table spell_component
* [spell_damage_type](spell_damage_type.md) - Table spell_damage_type
* [spell_doc](spell_doc.md) - Table spell_doc
* [spell_duration](spell_duration.md) - Table spell_duration
* [spell_range](spell_range.md) - Table spell_range
* [spell_school](spell_school.md) - Table spell_school
* [weapon](weapon.md) - Your class grants proficiency in certain weapons, reflecting both the class’s focus and the tools you are most likely to use. Whether you favor a longsword or a longbow, your weapon and your ability to wield it effectively can mean the difference between life and death while adventuring. The Weapons table shows the most common weapons used in the fantasy gaming worlds, their price and weight, the damage they deal when they hit, and any special properties they possess
