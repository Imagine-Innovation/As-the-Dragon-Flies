# As the Dragon Flies: A Digital RPG Adventure Platform

A web platform for Dungeons & Dragons-style role-playing adventures, built on the Yii2 Advanced Application Template.
- **Users and testers:** sections 1 to 3 explain what the application does, how to install it and how to use it.
- **Contributors:** sections 4 to 7 explain the architecture, the development rules, how to keep the project knowledge base up to date, and how to submit changes.
- **AI coding agents** (such as Google Jules) follow [`AGENTS.md`](AGENTS.md), which summarizes the same rules in a form optimized for agents.

Details live in the project knowledge base, [`knowledge/`](knowledge/index.md), an [Open Knowledge Format (OKF) v0.2](https://github.com/GoogleCloudPlatform/knowledge-catalog/blob/main/okf/SPEC.md) bundle. This README summarizes it and links to it.

Source repository: https://github.com/Imagine-Innovation/As-the-Dragon-Flies

---

## 1. Purpose

**As the Dragon Flies** is a web platform for turn-based role-playing adventures in the style of Dungeons & Dragons:
- Players create characters, gather in a tavern and play quests together in real time on a virtual tabletop.
- Designers write the stories that players play.
- Administrators run the platform.

| Role | Application | What they do |
|---|---|---|
| Player | `frontend/` | Sign up, build characters, join a quest in the tavern, play on the virtual tabletop (VTT), chat, manage inventory and shop |
| Designer / Game Master | `backend/` | Write stories, chapters, missions, actions and outcomes; define races, classes, items and spells |
| Administrator | `backend/` | Manage users and access rights, follow the KPI dashboard, monitor the database |

**Stack:**
- PHP 8.4 on the Yii2 Advanced Application Template, with Bootstrap 5.
- MariaDB 10.11.
- Plain ES6 JavaScript.
- Real-time updates by HTTP long polling.

More: [project overview](knowledge/project/overview.md) · [tech stack](knowledge/project/stack.md) · [glossary](knowledge/project/glossary.md).

---

## 2. Installation

**Prerequisites:** PHP 8.4 CLI with the `mbstring`, `xml`, `curl`, `zip` and `pdo_mysql` extensions; Composer; MariaDB 10.11.

1. **Install PHP 8.4:**
   - With `sudo`: `sudo apt update && sudo apt install php-cli php-common php-mbstring php-xml php-curl php-zip php-mysql`
   - Without `sudo` (for example, an agent sandbox): use the user-space install script in [local setup](knowledge/runbooks/local-setup.md#user-space-php-84-install).
2. **Install the PHP dependencies:** `composer install`
3. **Initialize the environment:** `php init`, then choose *Development*. This creates the `*-local.php` configuration files, which must never be committed.
4. **Create the database:**
   - Create a MariaDB database with the `utf8mb4_unicode_ci` collation.
   - Import `v03.sql`, which holds the schema and the reference data.
   - Set the DSN and credentials in `common/config/main-local.php`.
5. **Apply later schema changes:** `php yii migrate`, then `php yii cache/flush-all`.
6. **Test database (optional):** see [database refresh](knowledge/runbooks/database-refresh.md).

Docker and Vagrant files are Yii template defaults with older versions (PHP 8.1, MySQL 5.7). They are not the reference setup: see [environments](knowledge/project/environments.md). Production deployment: see [deploy](knowledge/runbooks/deploy.md).

---

## 3. Usage

**Start the applications (development):**
- Player application: `php yii serve --docroot=@frontend/web --port=8080`, then open http://localhost:8080
- Administration: `php yii serve --docroot=@backend/web --port=8081`, then open http://localhost:8081

**Roles:** what a user can do is set by three flags on the `user` table, `is_player`, `is_designer` and `is_admin`, and by the access-rights matrix that administrators edit in the backend. See [access control](knowledge/architecture/access-control.md).

**Playing (frontend):**
1. Sign up and confirm your email, then log in.
2. Build a character with the character builder: race, class, background, abilities, skills, equipment and avatar.
3. Go to the tavern, join a table and wait for the other players.
4. When the quest starts, play your turns on the virtual tabletop: actions, dice rolls, chat and equipment. Other players' actions appear in real time.

**Designing (backend):** write a story, then its chapters and missions, then the actions and their outcomes. Define the reference data (races, classes, items, spells) that stories use.

**Administering (backend):** manage users and their roles, edit access rights, and follow the KPI dashboard and database monitoring.

---

## 4. Architecture (for contributors)

The project follows the Yii2 Advanced Application Template:

```
├── backend/     Administration and story-authoring application
├── common/      Code shared by all applications: models (one Active Record per table),
│                gameplay managers, real-time events, widgets, helpers, translations, shared CSS/JS
├── console/     Console commands and migrations
├── frontend/    Player application: tavern, character builder, virtual tabletop, shop
├── knowledge/   Project knowledge base (OKF), read by agents and humans
├── environments/  Templates used by `php init` for the *-local.php files
└── v03.sql      Database schema and reference data (118 tables)
```

**Key subsystems:**

| Subsystem | Summary | Details |
|---|---|---|
| Gameplay engine | Managers in `common/components/gameplay/` (quest, turns, actions, combat, tavern, chat) | [gameplay engine](knowledge/architecture/gameplay-engine.md) |
| Real-time events | Events are stored as `notification` rows and delivered by HTTP long polling (`quest/ajax-wait-events`) | [real-time events](knowledge/architecture/real-time-events.md), [ADR-0002](knowledge/decisions/0002-http-long-polling.md) |
| Access control | Role flags on `user` plus `access_right` rows, checked by `AccessRightsManager::isRouteAllowed()` | [access control](knowledge/architecture/access-control.md) |
| Context | Current player, quest and session state | [context manager](knowledge/architecture/context-manager.md) |
| Data model | 118 tables; `AppStatus` enum for statuses | [domain model](knowledge/domain/model-overview.md), [tables](knowledge/domain/tables/index.md), [AppStatus](knowledge/domain/app-status.md) |
| UI | Dark fantasy design system in `common/web/css/dragon-lite.css` | [design system](knowledge/design-system/index.md) |
| Translations | English and French catalogs in `common/messages/` | [i18n](knowledge/architecture/i18n.md) |

**Shared library conventions (`common/`):**
- **Helpers** are static helper classes.
- **Widgets** are Yii2 `Widget` classes.
- **Components** are service classes in `common/components/`, instantiated with a configuration array, for example `new MyModule(['playerId' => $playerId])`.

More: [architecture overview](knowledge/architecture/overview.md) · [architecture decisions](knowledge/decisions/index.md).

---

## 5. Development rules (for contributors)

### Non-negotiable rules
Each rule has documented exceptions in its linked page.

| Rule | Details |
|---|---|
| `declare(strict_types=1);` and complete typing of arguments, properties and return values in every PHP file (except view templates) | [strict typing](knowledge/conventions/php/strict-typing.md) |
| Use `readonly` classes and properties (except Active Record models and stateful services) | [immutability](knowledge/conventions/php/immutability.md) |
| Never concatenate user input into SQL: use prepared statements or the Query Builder; whitelist or quote identifiers | [SQL security](knowledge/conventions/php/sql-security.md) |
| Single responsibility and constructor-injected interfaces | [SOLID and DI](knowledge/conventions/php/solid-di.md) |
| Use constructor property promotion, `match`, named arguments and attributes | [PHP 8 features](knowledge/conventions/php/php8-features.md) |
| PHPStan level 9 on custom classes | [static analysis](knowledge/conventions/static-analysis.md) |
| Every new component, helper or service ships with happy-path, boundary and edge-case tests | [testing](knowledge/conventions/testing.md) |
| Every controller action has an `AccessControl` rule that uses `AccessRightsManager::isRouteAllowed()` | [access control](knowledge/architecture/access-control.md) |
| UI work (views, CSS, widgets) follows the design system and its tokens | [design system](knowledge/design-system/index.md) |
| In `web/` folders, analyze `.css` and `.js` files but skip media, fonts, minified vendor files and `web/offline/` | [web assets parsing](knowledge/conventions/web-assets-parsing.md) |

All conventions: [conventions index](knowledge/conventions/index.md). AI agents also follow the [agentic engineering principles](knowledge/conventions/agentic-engineering.md) and the [guardrails](knowledge/conventions/guardrails.md).

### Commands
| Task | Command |
|---|---|
| All tests | `vendor/bin/codecept run` |
| One application | `cd common && ../vendor/bin/codecept run unit` (same pattern for `frontend/` and `backend/`) |
| One test class or method | `vendor/bin/codecept run <path/to/TestClass.php>[:<methodName>]` |
| Static analysis | `vendor/bin/phpstan analyze` (level 9, root `phpstan.neon`; add `--memory-limit=1G` for large runs) |
| Migrations | `php yii migrate` |

More: [run tests](knowledge/runbooks/run-tests.md) · [static analysis](knowledge/runbooks/static-analysis.md) · [migrations](knowledge/runbooks/migrations.md) · [troubleshooting](knowledge/runbooks/troubleshooting.md).

### Coding style
Follow the Yii2 conventions and PSR-12, and write clear, commented code. See [coding style](knowledge/conventions/coding-style.md).

---

## 6. Knowledge base and update rules

The knowledge base in `knowledge/` is the project memory. It lets agents and new contributors understand the repository without relearning it at every task.

**Read it before acting:**
- Start with [`knowledge/index.md`](knowledge/index.md).
- Then read only the folder indexes and concepts relevant to the task, for example `architecture/index.md` or `domain/tables/index.md`.
- Search `knowledge/` before writing, and update an existing concept rather than creating a duplicate.

**Update it after validated work:**
- Once a piece of work has been validated, the knowledge base MUST be updated in the same change set as the code. This applies to people and agents.
- For agents, validated means the user approved the work explicitly, or confirmed it after tests and PHPStan pass. For people, it means the pull request is ready for review.
- The update has three parts:
  1. Edit the matching concepts and set `generated.by` and `generated.at`.
  2. Add a line to `knowledge/log.md`.
  3. List the knowledge files that changed in the task summary or the pull request description.
- Skip rejected or unvalidated work, throwaway prototypes, and changes with no lasting knowledge value such as typo fixes or formatting.

A pull request that changes the architecture, the data model, a convention or a procedure without updating `knowledge/` is incomplete. Reviewers check knowledge changes like code. The trigger table that maps each kind of change to the pages to update is in [knowledge base maintenance](knowledge/conventions/memory-maintenance.md).

**Status and verification:**
- Concepts written by agents use `status: draft` and `generated.by: <agent>/<version>`.
- Only humans add `verified` and promote a concept to `status: stable`.
- When an agent changes the substance of a verified concept, it comments out the `verified` line so a human checks the concept again.

**Never write secrets to `knowledge/`:** no passwords, keys, `*-local.php` contents or personal data.

---

## 7. Contributing

Contributions are welcome: bug fixes, new features and documentation improvements.

**Get involved:**
- Check the GitHub issues for existing bugs, feature requests and discussions.
- For a new idea, open an issue to discuss it before starting significant work.

**Development process:**
1. **Fork and branch:** fork the repository and create a feature branch from `main`: `git checkout -b feature/your-feature-name`
2. **Code:** follow the [development rules](#5-development-rules-for-contributors). If you add a dependency, update `composer.json` and run `composer update`.
3. **Test:** add Codeception tests for every new feature or bug fix, in `common/tests`, `frontend/tests` or `backend/tests`. Make sure all tests and PHPStan pass (see [commands](#commands)).
4. **Update the knowledge base:** see [section 6](#6-knowledge-base-and-update-rules).
5. **Commit:** write clear messages with a type prefix and the issue reference, for example `feat: Implement player avatar upload (Fixes #123)`.

**Submit a pull request:**
1. Push your feature branch to your fork.
2. Open a pull request against `main`, with a clear title, a detailed description and links to the related issues (for example "Fixes #123").
3. Address the review comments promptly.

More: [git workflow](knowledge/conventions/git-workflow.md).

**Community and license:** all contributors follow the [Code of Conduct](CODE_OF_CONDUCT.md). To report a vulnerability, see [SECURITY.md](SECURITY.md). License: [LICENSE.md](LICENSE.md).

Thank you for contributing!
