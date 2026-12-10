---
type: Convention
title: "Knowledge base maintenance after validated work"
description: "Once the user has validated an agent's work, the agent updates the matching knowledge/ concepts and log.md in the same change set, then reports what it updated."
tags: [conventions, agents, okf, memory]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Rule
**Policy:** When the user has validated a piece of work, the agent MUST update the knowledge base before closing the task. The update goes in the same branch and change set as the code, so it is reviewed with it.

**Validated work** means one of the following:
- The user explicitly approves or accepts the result (for example "OK", "validated", "merge it", or an approved review).
- The user confirms the result after the required checks pass: tests (`vendor/bin/codecept run`) and static analysis (`vendor/bin/phpstan analyze`).

**Exceptions (no knowledge base update):**
- Work that was rejected, abandoned or not yet validated.
- Exploratory spikes and throwaway prototypes (Vibe Coding, see [agentic engineering](/conventions/agentic-engineering.md)).
- Changes with no lasting knowledge value: typo fixes, formatting, or refactors that change no behavior, structure or convention.

When only part of the work is validated, record only the validated part.

# Procedure
1. **Find the impacted concepts:** use the trigger table below and search `knowledge/` for the classes, tables and routes you touched.
2. **Update rather than duplicate:**
   - Edit the existing concept.
   - Create a new one only when nothing covers the subject, and add it to its folder `index.md`.
3. **Front matter:**
   - Set `generated.by: <agent>/<version>` and `generated.at` to the current ISO 8601 time with offset.
   - New concepts use `status: draft`.
   - When you change the substance of a human-verified concept, comment out its `verified` line so a human re-verifies it.
   - Never add `verified` yourself.
4. **Placeholders:** if the work answers a `[TO COMPLETE]` or `[TO CONFIRM]` marker, replace the marker with the fact. Never invent content to remove a marker.
5. **Log:** add one line per change to [`log.md`](/log.md), under today's date heading, newest date first:
   `* **Update**: <what changed> in [<concept>](/<path>.md) (<task, issue or PR reference>).`
   Use **Creation** for new concepts and **Deprecation** for concepts set to `status: deprecated`.
6. **Check before finishing:**
   - Front matter is valid YAML.
   - Every `/…` link resolves inside `knowledge/`.
   - Every link to code uses a relative path (`../`).
   - There are no secrets or personal data.
7. **Report:** end the task summary with a "Knowledge base updated" list of the files you changed, or "No knowledge base update needed" with the reason.

The [guardrails](/conventions/guardrails.md) still apply: never push or amend without approval.

# Trigger table
| Validated change | Concepts to update |
|---|---|
| New or changed table, column, index or foreign key; new migration | `domain/tables/<table>.md`, `domain/tables/index.md`, `domain/model-overview.md` (ER diagram), `architecture/console.md` (migration list) |
| Table purpose learned or confirmed | `domain/tables/<table>.md` (`# Purpose`, `description`) |
| `AppStatus` values | `domain/app-status.md` |
| New controller, action or route | `architecture/frontend.md` or `architecture/backend.md` (file map), `architecture/access-control.md` when access rights change |
| Gameplay managers or rules | `architecture/gameplay-engine.md` |
| Real-time event type or polling behavior | `architecture/real-time-events.md` |
| Context or session handling | `architecture/context-manager.md` |
| Shared widget | `architecture/common-widgets.md` |
| Client JavaScript | `architecture/client-js-library.md`, `architecture/frontend-vtt.md`, `architecture/frontend-equipment.md` |
| CSS, tokens, UI components | the matching page under `design-system/` |
| Translation category or language | `architecture/i18n.md` |
| Application component or configuration | `architecture/config-environments.md` |
| Composer or front-end dependency | `project/stack.md` |
| New or changed command or script | the matching page under `runbooks/` |
| Bug fixed with a non-obvious cause | `runbooks/troubleshooting.md` |
| Architectural choice | new ADR in `decisions/` (copy `_template.md`, next number) and `decisions/index.md` |
| Convention agreed with the user | the matching page under `conventions/` |
| New domain or RPG term | `project/glossary.md` |
