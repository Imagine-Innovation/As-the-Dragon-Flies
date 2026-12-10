---
type: Database Table
title: "race_group_language table"
description: "List of languages spoken by a given race group. Model common\\models\\RaceGroupLanguage."
tags: [domain, table, rules]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../../common/models/RaceGroupLanguage.php
    title: "Source code"
---

# Purpose
List of languages spoken by a given race group

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `race_group_id` 🔑 | `int(10) unsigned` | no | Foreign key to “race_group” table |
| `language_id` 🔑 | `int(10) unsigned` | no | Foreign key to “language” table |

# Foreign keys
- `race_group_id` → [race_group](/domain/tables/race_group.md) (`id`) — on delete cascade on update cascade
- `language_id` → [language](/domain/tables/language.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\RaceGroupLanguage`](../../../common/models/RaceGroupLanguage.php)
