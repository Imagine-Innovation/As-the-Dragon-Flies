---
type: Architecture Note
title: "Configuration and environments"
description: "How Yii2 Advanced merges config files per environment (Development/Production via php init), local files, application ids and shared params."
tags: [architecture, config, environments]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../environments/index.php
    title: "Source code"
  - id: c2
    resource: ../../common/config/main.php
    title: "Source code"
  - id: c3
    resource: ../../common/config/params.php
    title: "Source code"
---

# Principle
`php init` copies `environments/dev/` (Development) or `environments/prod/` (Production) into each application. It also makes `yii` and `yii_test` executable and generates cookie validation keys in `backend/config/main-local.php`, `frontend/config/main-local.php` and `common/config/codeception-local.php`.

# Local files (not versioned)
| File | Content |
|---|---|
| `common/config/main-local.php` | `db` connection (default DSN `mysql:host=localhost;dbname=yii2advanced`, charset `utf8`) and `mailer` (Symfony Mailer, `useFileTransport => true` in dev) |
| `common/config/test-local.php` | Test database (default `yii2advanced_test`) |
| `common/config/params-local.php`, `codeception-local.php` | Local params, test cookie key |
| `<app>/config/main-local.php` | Cookie validation key, debug/gii modules in dev |

> Never copy the contents of `*-local.php` files here.

# Merge order (frontend example)
1. `common/config/main.php` 2. `common/config/main-local.php` 3. `frontend/config/main.php` 4. `frontend/config/main-local.php`

# Applications
| App | Yii `id` | Name |
|---|---|---|
| frontend | `app-frontend` (`AccessRightsManager::APP_FRONTEND`) | As the Dragon Flies |
| backend | `app-backend` (`AccessRightsManager::APP_BACKEND`) | Admin Panel |
| console | `app-console` | |

Pretty URLs are not enabled in the frontend (routes look like `index.php?r=game/view&id=…`).

# Shared parameters (`common/config/params.php`)
| Key | Default |
|---|---|
| `adminEmail`, `supportEmail`, `senderEmail`, `senderName` | Template placeholders (`example.com`) [TO COMPLETE] |
| `user.passwordResetTokenExpire` | `3600` |
| `user.passwordMinLength` | `8` |

Global components (cache, schema cache, log, i18n): see [common](/architecture/common.md).
