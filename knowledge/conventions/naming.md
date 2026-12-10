---
type: Convention
title: "Naming"
description: "Naming conventions observed in the schema and code: tables, columns, keys, models, controllers, migrations, i18n categories."
tags: [conventions, naming]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../v03.sql
    title: "Source code"
  - id: c2
    resource: ../../common/models/
    title: "Source code"
  - id: c3
    resource: ../../console/migrations/
    title: "Source code"
---

| Item | Convention | Example |
|---|---|---|
| Table | `snake_case`, singular | `quest_player`, `class_equipment` |
| Join table | `<table1>_<table2>` | `story_tag`, `race_group_language` |
| Primary key | `id` (unsigned int, auto-increment), or composite keys in join tables | `player_item (player_id, item_id)` |
| Foreign key column | `<table>_id`, or `<role>_<table>_id` | `story_id`, `current_player_id`, `head_item_id` |
| FK constraint | `<table>_ibfk_<n>`; index `fk_<name>` | `quest_ibfk_1`, `fk_story` |
| Column comment | Every column has a `COMMENT`; FKs say `Foreign key to “x” table` | |
| Timestamps | Unix `int` columns `created_at`, `updated_at`, `started_at`… | |
| Status columns | `smallint` holding an [AppStatus](/domain/app-status.md) value | `quest.status` default `100` |
| Active Record model | PascalCase of the table, in `common/models/` | `quest_player` → `QuestPlayer` |
| Controller | `XxxController`, route `xxx/action-name`; AJAX actions prefixed `ajax` | `actionAjaxWaitEvents` → `quest/ajax-wait-events` |
| JS class per file | kebab-case file, PascalCase class | `quest-game.js` → `VirtualTableTop` |
| Migration | `m<yymmdd>_<hhmmss>_<action>` | `m261120_100000_merge_player_body_into_player` |
| i18n category | `app`, `app/guest`, `app/lobby`, `app/game`, `app/error`, `app/item` | see [i18n](/architecture/i18n.md) |
