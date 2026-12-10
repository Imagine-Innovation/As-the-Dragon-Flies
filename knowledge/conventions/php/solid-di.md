---
type: Convention
title: "SOLID and dependency injection"
description: "Apply SRP and dependency inversion; inject interface dependencies through constructors."
tags: [conventions, php, solid-di]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Policy
Apply Single Responsibility Principle (SRP) and Dependency Inversion (DI). Inject interface dependencies via constructors rather than directly instantiating concrete classes inside services.

# Exceptions
- Lightweight value objects, data transfer objects (DTOs), framework widgets, or Active Record models instantiated contextually via Yii configuration arrays or static factory methods (e.g., `$module = new MyModule(['playerId' => $playerId])`).

See the [common library conventions](/architecture/common.md).
