---
type: Decision
title: "ADR-0002 Real-time updates through HTTP long polling"
description: "Real-time game events are stored in the notification table and delivered by HTTP long polling instead of WebSockets."
tags: [decision]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
decision_status: accepted
date: YYYY-MM-DD   # [TO COMPLETE]
sources:
  - id: c1
    resource: ../../common/components/gameplay/EventWaiter.php
    title: "Source code"
  - id: c2
    resource: ../../console/migrations/m261119_120000_drop_quest_session_table.php
    title: "Source code"
---

> Reconstructed from the code; rationale to be confirmed by the team.

# Context
Players in a quest must see each other's actions, turns and chat in real time. The application must work on standard PHP hosting without a persistent socket server.

# Decision
Persist events as `notification` rows and serve them through `quest/ajax-wait-events`, a request blocked server-side up to 25 s by `EventWaiter` (checks every 0.3 s). The `quest_session` table is not used (dropped by `m261119_120000_drop_quest_session_table`).

# Consequences
- No WebSocket daemon to run or host.
- Many requests per player: schema cache and persistent PDO connections are enabled in `common/config/main.php`.
- Details: [real-time events](/architecture/real-time-events.md).
