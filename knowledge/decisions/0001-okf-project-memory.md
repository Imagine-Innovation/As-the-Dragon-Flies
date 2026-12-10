---
type: Decision
title: "ADR-0001 OKF project memory"
description: "Agent memory is an OKF bundle in knowledge/, versioned in the repository, with a short root AGENTS.md pointing to it."
tags: [decision, agents, okf]
status: stable
generated: { by: human:CHANGEME, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
decision_status: accepted
date: 2026-12-10
sources:
  - id: okf-spec
    resource: https://github.com/GoogleCloudPlatform/knowledge-catalog/blob/main/okf/SPEC.md
    title: Open Knowledge Format v0.2
---

# Context
AI agents relearn the repository on every new request. They need persistent, structured project knowledge that separates always-needed guardrails from detailed reference material loaded on demand.

# Decision
Keep an OKF v0.2 memory in `knowledge/`.[^okf-spec] The root `AGENTS.md` keeps only the guardrails, the non-negotiable rules, the essential commands and the instruction to read `knowledge/` first.

# Consequences
- The memory follows branches and goes through code review.
- It must be kept up to date with every significant change: agents update it after each validated piece of work ([knowledge base maintenance](/conventions/memory-maintenance.md)).

[^okf-spec]: Open Knowledge Format v0.2
