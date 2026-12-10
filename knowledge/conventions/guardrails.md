---
type: Convention
title: "Guardrails"
description: "Actions agents must not take without explicit user approval: pushes, amends, infra/migrations changes, deleting tests."
tags: [conventions, agents, guardrails]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

> These rules are also repeated in the root `AGENTS.md` so they are always loaded.

- Never run `git push`, `git commit --amend`, or force pushes without asking first, unless the user explicitly authorizes it in the request.
- Never modify files under /infra or /migrations without explicit confirmation, unless the task itself requires it and the user approves the change.
- Don't delete tests to make a build pass. Fix the code or flag the test as broken.

# Open question
- [TO CONFIRM] The repository has no root `/infra` or `/migrations` folder; migrations live in `console/migrations/`. Does the `/migrations` guardrail cover that folder (and `v03.sql`)?
