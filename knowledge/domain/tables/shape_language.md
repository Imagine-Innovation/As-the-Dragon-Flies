---
type: Database Table
title: "shape_language table"
description: "Sometimes a monster can understand a language but can't speak it, and this is noted in its entry. Model common\\models\\ShapeLanguage."
tags: [domain, table, creature]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/ShapeLanguage.php
    title: "Source code"
---

# Purpose
Sometimes a monster can understand a language but can't speak it, and this is noted in its entry.

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `shape_id` 🔑 | `int(10) unsigned` | no | Foreign key to “shape” table |
| `language_id` 🔑 | `int(10) unsigned` | no | Foreign key to “language” table |

# Foreign keys
- `shape_id` → [shape](/domain/tables/shape.md) (`id`) — on delete cascade on update cascade
- `language_id` → [language](/domain/tables/language.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\ShapeLanguage`](../../../common/models/ShapeLanguage.php)
