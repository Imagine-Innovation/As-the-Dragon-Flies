---
type: Database Table
title: "character_trait table"
description: "Table character_trait. Model common\\models\\CharacterTrait."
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
    resource: ../../../common/models/CharacterTrait.php
    title: "Source code"
---

# Purpose
[TO COMPLETE]

# Schema
| Column | Type | Nullable | Comment |
|---|---|---|---|
| `id` 🔑 | `int(10) unsigned` | no | Primary key |
| `name` | `varchar(64)` | no | Character trait |
| `description` | `mediumtext` | no | Description |
| `dice` | `varchar(8)` | no | Dice to roll to randomly assign a trait to a player regarding its background |

# Foreign keys
- None

# Referenced by
[background_trait](/domain/tables/background_trait.md), [player_trait](/domain/tables/player_trait.md)

# Code
- Active Record model: [`common\models\CharacterTrait`](../../../common/models/CharacterTrait.php)
