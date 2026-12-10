---
type: Architecture Note
title: "Context manager"
description: "ContextManager keeps user, active player, active quest and language in session across requests and AJAX calls."
tags: [architecture, session, context]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/components/ContextManager.php
    title: "Source code"
---
`ContextManager` initializes and maintains runtime session state across HTTP requests and AJAX calls:
```
 +-----------------------------------------------------------------------+
 |                         ContextManager                                |
 +-----------------------------------------------------------------------+
 |  - initContext(?User $user): Sets session user, language, & player    |
 |  - updatePlayerContext(?int $playerId): Sets active player & avatar   |
 |  - updateQuestContext(?int $questId): Sets active quest & status      |
 |  - getContext(): Returns associative array of current session state   |
 +-----------------------------------------------------------------------+
```
Key guarantees enforced by `ContextManager`:
* Automatically hooks into `afterLogin` event on the `user` component in both `frontend` and `backend`.
* Sets `Yii::$app->language` based on user model preference or 30-day language cookie (`LanguageSelector::getLangCookie()`).
* Automatically syncs active player (`playerId`, `playerName`, `avatar`) and active quest (`questId`, `questName`, `inQuest`).

# Hook in the applications
```php
'on afterLogin' => function ($event) {
    ContextManager::initContext($event->identity);
}
```
The VTT mirrors part of this context in hidden inputs, see [VTT](/architecture/frontend-vtt.md).
