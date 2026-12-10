# AGENTS.md — AI Agent Directives

**As the Dragon Flies** — Yii2 Advanced Application Template project. `frontend/` is a turn-based online RPG (Dungeons & Dragons style); `backend/` is the administration app. Human-oriented overview: `README.md`.

## Project memory (OKF) — read before acting
- MUST read `knowledge/index.md` first (then e.g. `architecture/index.md`, `domain/tables/index.md`), then only the folder indexes and concepts relevant to the task.
- MUST search `knowledge/` before writing: update an existing concept rather than creating a duplicate.
- MUST update the knowledge base once the user has validated your work (explicit approval, or confirmation after tests and PHPStan pass). Do this in the same change set as the code: update the matching concepts (`generated.by`/`generated.at`), add a line to `knowledge/log.md`, and end your summary with the list of knowledge files you updated. Skip rejected or unvalidated work and throwaway prototypes → `knowledge/conventions/memory-maintenance.md`
- Agent-created concepts use `status: draft` and `generated.by: <agent>/<version>`. Only humans add `verified`.
- NEVER write secrets to `knowledge/` (passwords, keys, `*-local.php` contents, personal data).

## Guardrails
- Never run `git push`, `git commit --amend`, or force pushes without asking first, unless the user explicitly authorizes it in the request.
- Never modify files under /infra or /migrations without explicit confirmation, unless the task itself requires it and the user approves the change.
- Don't delete tests to make a build pass. Fix the code or flag the test as broken.

## Non-negotiable rules (details in `knowledge/conventions/`)
- `declare(strict_types=1);` and exhaustive typing in PHP files → `conventions/php/strict-typing.md`
- No user input concatenated into SQL → `conventions/php/sql-security.md`
- PHPStan level 9 on custom classes → `conventions/static-analysis.md`
- Every controller action has an `AccessControl` rule using `AccessRightsManager::isRouteAllowed()` → `knowledge/architecture/access-control.md`
- UI work (views, CSS, widgets) follows the design system and its tokens → `knowledge/design-system/index.md`
- New components, helpers and services ship with happy-path, boundary and edge-case tests → `conventions/testing.md`

## Commands
- Install: `composer install` (PHP 8.4 CLI required → `knowledge/runbooks/local-setup.md`)
- Test: `vendor/bin/codecept run` · Static analysis: `vendor/bin/phpstan analyze`
- Dev servers: `php yii serve --docroot=@frontend/web --port=8080` · `php yii serve --docroot=@backend/web --port=8081`
