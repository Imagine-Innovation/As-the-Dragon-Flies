---
type: Database Table
title: "spell_doc table"
description: "Table spell_doc. Model common\\models\\SpellDoc."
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
    resource: ../../../common/models/SpellDoc.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `spell_id` | `int(10) unsigned` | no | Foreign key to “spell” table |
| `name` | `varchar(64)` | no | Chapter |
| `sort_order` | `smallint(5) unsigned` | no | Sort order |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- `spell_id` → [spell](/domain/tables/spell.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\SpellDoc`](../../../common/models/SpellDoc.php)
