---
type: Architecture Note
title: "Architecture overview"
description: "Repository directory structure and responsibilities of the backend, common, console and frontend applications."
tags: [architecture, yii2]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Directory structure
```
project/
├── backend/
│   ├── controllers/
│   ├── models/
│   ├── tests/
│   ├── views/
│   ├── web/
│   ├── widgets/
│   └── ...
├── common/
│   ├── components/
│   ├── config/
│   ├── models/
│   ├── services/
│   ├── tests/
│   ├── widgets/
│   └── ...
├── console/
│   ├── controllers/
│   └── migrations/
├── frontend/
│   ├── controllers/
│   ├── models/
│   ├── tests/
│   ├── views/
│   ├── web/
│   ├── widgets/
│   └── ...
├── composer.json
└── ...
```

# Application responsibilities
| Directory | Role | Depends on |
|---|---|---|
| `backend/` | Configuration and management application for site administration | common |
| `common/` | Components shared between backend and frontend; `common/models/` holds the Active Record definitions mirroring the database schema | — |
| `console/` | Console commands (migrations, maintenance tasks); no custom command yet | common |
| `frontend/` | Turn-based online RPG web application (Dungeons & Dragons style) | common |
| `environments/` | `php init` templates (dev, prod) | — |
| `tools/` | `phpcs.xml` (PSR-12 ruleset) | — |
| `verification/` | Playwright check of the rich text editor | — |
| `vagrant/`, `Vagrantfile`, `docker-compose.yml` | Template dev environments | — |
| `v03.sql` | MariaDB dump: schema and reference data | — |

Framework: latest version of the **Yii2 Advanced Application Template**.

# Details
- [Common](/architecture/common.md) · [Frontend](/architecture/frontend.md) · [Backend](/architecture/backend.md) · [Console](/architecture/console.md)
- Which `web/` assets agents should read: [web assets parsing policy](/conventions/web-assets-parsing.md)

> **Containers:** Docker files are `docker-compose.yml`, `frontend/Dockerfile` and `backend/Dockerfile` (Yii template defaults). See [environments](/project/environments.md).

# Cross-cutting subsystems
* [Context manager](/architecture/context-manager.md) · [Access control](/architecture/access-control.md) · [Gameplay engine](/architecture/gameplay-engine.md) · [Real-time events](/architecture/real-time-events.md) · [Localization](/architecture/i18n.md)
