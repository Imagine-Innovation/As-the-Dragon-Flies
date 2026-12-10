---
type: Architecture Note
title: "Access control"
description: "Role flags on user plus access_right rules, checked by AccessRightsManager inside deferred AccessControl match callbacks in both web apps."
tags: [architecture, security, access-control]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/components/AccessRightsManager.php
    title: "Source code"
---
# Principle
Provides role-based access control checking without heavy RBAC database overhead.
* **Roles:** Checked via user flags (`is_admin`, `is_designer`, `is_player`).
* **Route Validation:** `AccessRightsManager::isRouteAllowed($controller)` evaluates controller routes based on user attributes and application scope (`APP_FRONTEND` vs `APP_BACKEND`).
* **Execution Guard:** Access control behaviors in controllers call `AccessRightsManager` within deferred match closures to prevent premature evaluation during controller instantiation.

# Data
- Role flags: `user.is_admin`, `user.is_designer`, `user.is_player` ([user](/domain/tables/user.md)).
- Rules per application/route/action: [access_right](/domain/tables/access_right.md); audit: [access_log](/domain/tables/access_log.md), [access_count](/domain/tables/access_count.md).
- Application ids: `AccessRightsManager::APP_FRONTEND` (`app-frontend`) and `APP_BACKEND` (`app-backend`), used as the Yii `id` of each app.

# Frontend
* **Role Enforcement:** All authenticated frontend users must have `is_player = true` (enforced at login level).
* **Access Control Behaviors:** Controllers use `yii\filters\AccessControl` with callback rules:
  ```php
  'rules' => [
      ['actions' => ['*'], 'allow' => false, 'roles' => ['?']],
      [
          'actions' => ['view', 'ajax-actions', ...],
          'allow' => true,
          'matchCallback' => function ($rule, $action) {
              return AccessRightsManager::isRouteAllowed($action->controller);
          },
          'roles' => ['@'],
      ],
  ]
  ```

# Backend
* **Role Verification:** Backend access is restricted to authenticated users where `is_admin = 1` or `is_designer = 1`. Non-privileged users are automatically logged out and redirected to the login page with an error flash message.
* **Access Control Behaviors:** Backend controllers implement `yii\filters\AccessControl` using `AccessRightsManager::isRouteAllowed($action->controller)` deferred inside match callbacks:
  ```php
  'rules' => [
      [
          'actions' => ['login', 'error'],
          'allow' => true,
      ],
      [
          'actions' => ['index', 'create', 'update', 'delete', ...],
          'allow' => true,
          'matchCallback' => function ($rule, $action) {
              return AccessRightsManager::isRouteAllowed($action->controller);
          },
          'roles' => ['@'],
      ],
  ]
  ```

# Sessions, cookies and CSRF
| | Frontend | Backend |
|---|---|---|
| Session cookie | `advanced-frontend` | `advanced-backend` |
| Identity cookie | `_identity-frontend` (httpOnly) | `_identity-backend` (httpOnly) |
| CSRF parameter | `_csrf-frontend` (sent as `X-CSRF-Token` header in AJAX) | `_csrf-backend` |

# Main `AccessRightsManager` methods
`isRouteAllowed()`, `isPublic()`, `getAccessRight()`, `checkAccess()`, `isMenuAllowed()`, `isActionButtonAllowed()`, `getAuthorizedIds()`, `isValidAttribute()`.

Decision: [ADR-0003](/decisions/0003-flag-based-access-control.md).
