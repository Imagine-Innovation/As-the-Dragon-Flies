---
type: Decision
title: "ADR-0003 Flag-based roles with access_right rules"
description: "Roles are boolean flags on user (is_admin, is_designer, is_player) combined with access_right rows, instead of Yii RBAC."
tags: [decision]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
decision_status: accepted
date: YYYY-MM-DD   # [TO COMPLETE]
sources:
  - id: c1
    resource: ../../common/components/AccessRightsManager.php
    title: "Source code"
---

> Reconstructed from the code; rationale to be confirmed by the team.

# Context
Frontend and backend need per-route permissions for three kinds of users.

# Decision
Use `user.is_admin`, `user.is_designer`, `user.is_player` and the `access_right` table, evaluated by `AccessRightsManager::isRouteAllowed()` in `AccessControl` match callbacks; log checks in `access_log` / `access_count`.

# Consequences
- No `authManager` / RBAC tables.
- Every new action needs an access rule; see [access control](/architecture/access-control.md).
