---
type: Convention
title: "Security and access control"
description: "Security rules: access-control callbacks, CSRF on AJAX, output escaping, safe SQL and Markdown sanitizing."
tags: [conventions, security]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../common/components/AccessRightsManager.php
    title: "Source code"
---

# Access control
- Every controller action needs an `AccessControl` rule calling `AccessRightsManager::isRouteAllowed()` inside a deferred `matchCallback`. Design: [access control](/architecture/access-control.md).
- Roles are user flags (`is_admin`, `is_designer`, `is_player`), not Yii RBAC ([ADR-0003](/decisions/0003-flag-based-access-control.md)).

# Requests and output
- AJAX requests send the CSRF token in `X-CSRF-Token` (handled by `AjaxUtils`).
- Escape dynamic values in views with `Html::encode()`; render story text with the `MarkDown` widget (escapes with `htmlspecialchars` before parsing).
- The long-polling endpoint only serves the player's session quest.

# SQL
See [SQL security by design](/conventions/php/sql-security.md).
