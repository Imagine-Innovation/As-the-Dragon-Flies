---
type: Glossary
title: "Glossary"
description: "Business and game terms, acronyms and where they live in the code."
tags: [project, glossary, domain]
status: draft
generated: { by: human:CHANGEME, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

| Term | Definition | In code |
|---|---|---|
| Story | Campaign authored by a designer; split into chapters | `story`, `StoryController` (backend) |
| Chapter | Sequential part of a story | `chapter.chapter_order` |
| Mission | Step/encounter of a chapter, with actions | `mission` |
| Action | Something a player can do in a mission (talk, search, fight…) | `action`, `ActionManager` |
| Reply | Dialogue option in a talk action | `reply` |
| Outcome | Result of an action: XP, gold, items, damage, mission jump | `outcome`, `OutcomeManager` |
| Quest | A running game of a story, with its players | `quest`, `QuestManager` |
| Tavern | Lobby where players gather before a quest starts | `TavernManager`, `quest-tavern.js` |
| VTT | Virtual table top, the game screen `game/view` | `VirtualTableTop` (`quest-game.js`) |
| Player | A user's character (not the user account) | `player`, `PlayerManager` |
| Designer | User allowed to author content in the backend | `user.is_designer` |
| Paperdoll | SVG body used to equip items | `EquipmentHandler` |
| Notification | Stored real-time event delivered by long polling | `notification`, `EventWaiter` |
| Scroll block | Parchment block for proclamations, quests, dungeon scrolls, secret maps | CSS `.scroll`, see [scroll block](/design-system/rpg-elements/scroll-block.md) |
| Dwarvish script | Text style for underground races, runes, stone carvings | Glagolitsa font, see [typography](/design-system/typography.md) |
| Scroll script | Text style for hand-written messages and magical notes | Bastarda font |
| Action item | Circular action icon over map images | CSS `.actions__item` |
| [Term] | [Definition] | [`common\models\Xxx`] |
