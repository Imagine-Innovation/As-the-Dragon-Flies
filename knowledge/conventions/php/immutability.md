---
type: Convention
title: "Class immutability"
description: "Use readonly classes and properties to prevent state mutation after instantiation."
tags: [conventions, php, immutability]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Policy
Use `readonly` for classes and properties to prevent state mutation after instantiation.

# Exceptions
- Active Record models (`yii\db\ActiveRecord` subclasses) whose properties represent mutable database rows.
- Stateful services, form models, or entities whose properties must be updated during lifecycle processing.
