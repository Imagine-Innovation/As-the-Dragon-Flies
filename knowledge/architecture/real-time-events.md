---
type: Architecture Note
title: "Real-time events (HTTP long polling)"
description: "Gameplay events are stored as notification rows and pushed to browsers through HTTP long polling (EventWaiter, quest/ajax-wait-events, NotificationClient)."
tags: [architecture, realtime, events]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/models/events/
    title: "Source code"
  - id: code2
    resource: ../../common/components/gameplay/EventWaiter.php
    title: "Source code"
  - id: code3
    resource: ../../frontend/web/js/quest-events.js
    title: "Source code"
---
# Server side
Real-time synchronization across clients is powered by event payloads in `common/models/events/` persisted as `notification` rows and delivered through HTTP long polling — no external WebSocket daemon is required.

## Event Flow
```
 [ PHP Gameplay Manager ]
          |
          v (Instantiates Event subclass, e.g. GameActionEvent)
  [ GameActionEvent::process() ]
          |
          +---> Creates QuestLog entry (localized via story language)
          |
          v
  [ createNotification() -> notification table row ]
          |
          v (polled by EventWaiter, server-side wait loop)
  [ quest/ajax-wait-events (HTTP long polling) ]
          |
          v (JSON response as soon as a new event exists)
  [ NotificationClient (Frontend JS) ]
```

## Key Event Types
| Event Model Class | Broadcast Type | Key Payload Fields | Client Action / Handler |
| :--- | :--- | :--- | :--- |
| `GameActionEvent` | `'game-action'` | `questId`, `playerId`, `outcomes`, `hpChange`, `itemChange` | Updates party status, triggers equipment refresh if items changed |
| `NextTurnEvent` | `'next-turn'` | `questId`, `currentPlayerId`, `turnNumber` | Triggers `vtt.refreshTurn()` |
| `NextMissionEvent` | `'next-mission'` | `questId`, `missionId`, `missionName` | Triggers `vtt.refreshMission()` |
| `GameOverEvent` | `'game-over'` | `questId`, `status`, `summary` | Redirects to quest summary screen |
| `SendingMessageEvent` | `'new-message'` | `questId`, `senderName`, `message` | Appends new chat line in chat feed |
| `PlayerJoiningEvent` / `PlayerQuittingEvent` | `'player-joined'` / `'player-quit'` | `questId`, `playerName` | Refreshes lobby/VTT party list |

## EventWaiter settings
| Constant | Value |
|---|---|
| `POLL_INTERVAL_MICROSECONDS` | `300_000` (0.3 s between database checks) |
| `DEFAULT_TIMEOUT_SECONDS` | `25` |

Other methods: `wait()`, `poll()`, `isQuestOver()`, `currentCursor()`, `purgeQuestNotifications()`.

# Client side
The real-time layer is powered by `NotificationClient` (`frontend/web/js/quest-events.js`).

## Connection Lifecycle
* The client posts to `quest/ajax-wait-events` (with `questId`, `playerId` and the `after` cursor in the POST body, plus the CSRF header); each request blocks server-side (up to ~25 s) in `QuestController::actionAjaxWaitEvents()` until a new `notification` row exists for the quest. The waited quest is always the player's session quest (`Yii::$app->session->get('questId')`), so a client cannot subscribe to another quest's stream.
* On the first call the client omits the `after` cursor; the server returns immediately with the current cursor (`EventWaiter::currentCursor()`), so a freshly loaded page only receives live events and never replays the quest history. A zero cursor (a quest with no notification yet) is accepted.
* Every polling answer also carries a `questOver` flag (`EventWaiter::isQuestOver()`). When it is `true` and no fresh `game-over` event was part of the answer, the client stops polling and joins the quest summary page — this covers a game page loaded just after the quest ended.
* A new request is issued immediately after each response — there is no JavaScript polling timer.
* Failed requests are retried automatically every 3 seconds.
* Audio chime (`music/ding.mp3`) signals new chat messages or updates.

## Handled Event Subscriptions
| Event Name | Action / Handler |
| :--- | :--- |
| `notification` | Calls `vtt.refresh()` to update member list and player stats. |
| `quest-started` | Redirects the browser to the VTT screen (`game/view`) for players still in the tavern. |
| `new-message` | Triggers `updateChatMessages()` to refresh chat feed via AJAX. |
| `game-action` | Invokes `handleGameAction(data)`: Updates party stats and triggers `equipmentHandler.refreshEquipment()` if items/stats changed. |
| `next-turn` | Invokes `vtt.refreshTurn(questId, playerId, detail)`. |
| `next-mission` | Invokes `vtt.refreshMission(questId, playerId, detail)`. |
| `game-over` | Displays toast, clears session via `quest/ajax-end-quest`, and redirects to `r=quest/summarize`. |
| `player-joined` / `player-quit` | Refreshes VTT member list and displays notification toast. |

Decision: [ADR-0002 long polling](/decisions/0002-http-long-polling.md). Storage: [notification](/domain/tables/notification.md).
