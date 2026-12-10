---
type: Architecture Note
title: "Gameplay engine"
description: "Turn-based RPG mechanics split into BaseManager subclasses: quest, action, outcome, player, combat, tavern and chat managers."
tags: [architecture, gameplay]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/components/gameplay/
    title: "Source code"
---

The gameplay mechanics are segregated into manager classes extending `BaseManager`:

```
                           +------------------+
                           |   BaseManager    |
                           +------------------+
                                    |
     +-----------------+------------+------------+-----------------+
     |                 |                         |                 |
     v                 v                         v                 v
+------------+  +--------------+          +--------------+  +---------------+
|QuestManager|  |ActionManager |          |OutcomeManager|  | PlayerManager |
+------------+  +--------------+          +--------------+  +---------------+
```

## QuestManager
* **Role:** Manages high-level quest progression, mission flow, and turn rotation.
* **Mission Transitions:**
  * `moveToNextMission(int $nextMissionId)`: Executes explicit transition to a specific mission branch.
  * `moveToNextDefaultMission()`: Progresses sequentially along the mission order tree.
  * After context updates, automatically advances if the target mission has no remaining valid actions.
* **Turn Lifecycle:** Handles turn rotation (`moveToNextTurn()`), advances turn sequence, updates `QuestProgress`, and logs round counters.

## ActionManager
* **Role:** Resolves available actions for players during their turn.
* **Action Eligibility:** Evaluates requirement checks (stat requirements, item conditions, class checks).
* **Dialogue Processing:** Resolves dialogue options (`Reply` trees) for 'talk' actions and formats conversation blocks for client UI rendering.

## OutcomeManager
* **Role:** Applies outcomes when an action is executed or evaluated.
* **State Modifications:**
  * Grants experience (`xp`) and gold/coins.
  * Awards or removes items (`Item` endowment via `PlayerItem`).
  * Applies damage or healing to player HP (`current_hp`).
  * Triggers mission jumps (`next_mission_id`).
* **Logging & Events:** Stores `dialogLog` into `QuestLog` and triggers `GameActionEvent` broadcast (persisted as a `notification` row).

## PlayerManager
* **Role:** Character attribute calculations, equipment modifiers, and combat formulas.
* **Key Mechanics:**
  * `calcAbilityModifier(int $score)`: Computes standard D&D ability modifier `floor(($score - 10) / 2)`.
  * `updateArmorClass(Player $player)`: Calculates total Armor Class (AC) based on equipped chest armor, helmet, shield, and DEX modifier, saving the result to `player.armor_class`.
  * Merged player ability helpers (`getAbilitiesAndSavingThrow`, `getPlayerWeaponProperties`, `EMPTY_ABILITIES`).

## TavernManager & ChatManager
* **TavernManager:** Controls table creation in the tavern lobby, player joins/leaves, and quest initiation.
* **ChatManager:** Handles quest and lobby chat message creation and triggers `SendingMessageEvent` broadcasts.

## CombatManager
`CombatManager` (`final`, extends `BaseManager`) handles combat rules such as death saving throws (`DEATH_SAVE_DC = 10`, three successes or failures) and stabilization (`STABILIZE_DC = 10`). Supporting enums live in `common/components/gameplay/combat/`: `CoverDegree`, `CreatureSize`, `DeathSaveOutcome`, `RollMode`, `VitalStatus`. [TO COMPLETE: attack and damage flow]

## EventWaiter
Server side of the long-polling loop, see [real-time events](/architecture/real-time-events.md).

How the VTT calls these managers: [VTT action flow](/architecture/frontend-vtt.md). Coding rules: [common code](/conventions/common-code.md).
