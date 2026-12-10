---
type: Runbook
title: "Migrations"
description: "Create, apply and revert database migrations in console/migrations."
tags: [runbook, migrations]
status: draft
generated: { by: human:CHANGEME, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

> Guardrail: changes under migrations require explicit confirmation, see [guardrails](/conventions/guardrails.md).

# Steps
- Create: `php yii migrate/create <name>`
- Apply: `php yii migrate`
- Revert: `php yii migrate/down 1`

# Context
The base schema comes from `v03.sql`; migrations only record later changes (see [console](/architecture/console.md)).

# Rules
- A shared migration is never edited afterwards.
- Update the table concept in [domain/tables](/domain/tables/).
- After applying a migration, run `php yii cache/flush-all` (schema cache).
- Write migrations with `declare(strict_types=1);`, typed `up(): void` / `down(): void`, column comments and named foreign keys (see [naming](/conventions/naming.md)).
