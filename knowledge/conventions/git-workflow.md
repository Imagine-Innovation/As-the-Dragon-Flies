---
type: Convention
title: "Git and contribution workflow"
description: "Feature branches, prefixed commit messages referencing issues, pull requests with review; agents never push without approval."
tags: [conventions, git]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c2
    resource: ../../.gitignore
    title: "Source code"
  - id: c3
    resource: ../../.github/dependabot.yml
    title: "Source code"
---

# Branches
- Default branch: `main`. Work on `feature/<name>` branches.

# Commits
- Clear messages with a type prefix and the issue reference, e.g. `feat: Implement player avatar upload (Fixes #123)`.
- Agents never push, amend or force-push without approval: see [guardrails](/conventions/guardrails.md).

# Pull requests
- Open a PR against the main development branch, with a clear title, a description and linked issues; address review comments.
- Changes to `knowledge/` are reviewed like code.

# Dependencies
- Update `composer.json`, then run `composer update`.

> **Note:** `.gitignore` ignores `/composer.lock` [TO CONFIRM whether the lock file should be committed]. `.github/dependabot.yml` has an empty `package-ecosystem`, so Dependabot does not run. There is no CI workflow in `.github/`.
