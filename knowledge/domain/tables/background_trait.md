---
type: Database Table
title: "background_trait table"
description: "Table background_trait. Model common\\models\\BackgroundTrait."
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
    resource: ../../../common/models/BackgroundTrait.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `background_id` 🔑 | `int(10) unsigned` | no | Foreign key to “background” table |
| `trait_id` 🔑 | `int(10) unsigned` | no | Foreign key to “character_trait” table |
| `score` 🔑 | `smallint(5) unsigned` | no | Value of the die roll used to determine the trait |
| `description` | `mediumtext` | yes | Short description |

# Foreign keys
- `background_id` → [background](/domain/tables/background.md) (`id`) — on delete cascade on update cascade
- `trait_id` → [character_trait](/domain/tables/character_trait.md) (`id`) — on delete cascade on update cascade

# Referenced by
None

# Code
- Active Record model: [`common\models\BackgroundTrait`](../../../common/models/BackgroundTrait.php)
