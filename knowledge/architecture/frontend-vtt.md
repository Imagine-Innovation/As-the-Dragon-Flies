---
type: Architecture Note
title: "Virtual table top (VTT)"
description: "game/view gameplay screen: VirtualTableTop JS class, hidden-input context and the action, dialogue, outcome and next-turn AJAX flow."
tags: [architecture, frontend, vtt, gameplay]
status: stable
generated: { by: vibe/1.0, at: 2026-12-22T08:54:51+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../frontend/controllers/GameController.php
    title: "Source code"
  - id: code2
    resource: ../../frontend/web/js/quest-game.js
    title: "Source code"
  - id: code3
    resource: ../../frontend/views/game/view.php
    title: "Source code"
---
The Virtual Table Top is the central gameplay module located at `r=game/view&uuid=<questUuid>`. Generated public quest URLs use the UUID; legacy numeric IDs remain accepted for existing links and internal session/AJAX lookups.

```
                    +----------------------------------+
                    |        game/view (PHP View)      |
                    |  (Hidden inputs store context)   |
                    +----------------------------------+
                                     |
                                     v
                    +----------------------------------+
                    |    VirtualTableTop (JS Class)    |
                    |     (quest-game.js lifecycle)    |
                    +----------------------------------+
                        /            |             \
                       /             |              \
                      v              v               v
            +--------------+  +--------------+  +---------------+
            | ajax-mission |  | ajax-actions |  |  ajax-player  |
            +--------------+  +--------------+  +---------------+
                      \              |              /
                       v             v             v
                    +----------------------------------+
                    |      GameController.php (PHP)    |
                    |    Evaluates Action Outcomes     |
                    +----------------------------------+
                                     |
                                     v
                    +----------------------------------+
                    |     NotificationClient (polling) |
                    | Broadcasts 'game-action' Event   |
                    +----------------------------------+
```

## State Synchronization via Hidden Input Tags
Context state is synchronized between client JS and server PHP using hidden `<input type="hidden">` DOM elements inside `frontend/views/game/view.php`:
* `#hiddenStoryId`
* `#hiddenQuestId`
* `#hiddenQuestUuid`
* `#hiddenQuestProgressId`
* `#hiddenQuestMissionId`
* `#hiddenCurrentPlayerId`
* `#hiddenCurrentPlayerName`
* `#hiddenPlayerId`
* `#hiddenQuestActionId`
* `#hiddenDialogLog`

`VirtualTableTop` manages internal `this.context` with `_loadContext()` and updates both memory and DOM elements during transitions using `updateContext()` and `_saveContext()`.

## Action Evaluation Flow
1. **Fetch Eligible Actions:** Client calls `game/ajax-actions?questProgressId=...`.
2. **Execute Action:** User clicks an action or dialogue choice (`talk(actionId, replyId)`, `reply(replyId)`).
3. **Dialogue Handling:** `game/ajax-dialog` returns dialogue snippet and appends formatted Markdown lines (`- [CharacterName](#) - text`) to `dialogLog`. Text-to-speech fallback uses Web Speech API (`SpeechSynthesisUtterance`) if no recorded audio exists.
4. **Outcome Evaluation:** `game/ajax-get-outcomes` triggers `OutcomeManager::evaluateActionResult()`, creates `game-action` event via `EventFactory`, logs entry in `QuestLog`, and opens `#gameModal`.
5. **Next Turn Transition:** `game/ajax-next-turn` validates whether actions remain or moves to next default mission via `QuestManager::moveToNextMission()`.

