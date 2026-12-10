---
type: Convention
title: "Agentic engineering principles"
description: "How AI agents work on this repository: agentic engineering, context engineering, harness reliance, orchestrator vs conductor modes."
tags: [conventions, agents, workflow]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# 1. Spectrum of AI-assisted development
**Policy:** Follow **Agentic Engineering** for production code (specifications, tests, CI/CD gates, guardrails).
**Exceptions:** Use **Vibe Coding** (rapid prototyping without strict harnesses) only when explicitly requested for throwaway POCs, internal quick scripts, or weekend prototypes.

# 2. Context engineering over prompt engineering
**Policy:** Thoroughly explore repository context (`AGENTS.md`, the [project memory](/index.md), the [design system](/design-system/index.md), existing code) before generating implementations.
**Exceptions:** Self-contained utility functions with no repository dependencies.

After the user validates the work, record what was learned in the knowledge base: see [knowledge base maintenance](/conventions/memory-maintenance.md).

# 3. Agent = model + harness
**Policy:** Rely on the surrounding harness (tools, sandboxes, test runners, static analysis) to verify code execution and diagnose errors.
**Exceptions:** Non-code documentation tasks or pure text updates.

# 4. Conductor vs. orchestrator modes
**Policy:** Operate in **Orchestrator Mode** for well-defined, autonomous tasks (delegating goals and reviewing final diffs).
**Exceptions:** Switch to **Conductor Mode** (step-by-step guidance and continuous diff inspection) for complex, unfamiliar, or high-risk architectural changes.
