---
type: Convention
title: "Common code rules"
description: "Rules for changes in common/: transactions, translation categories, pure ES6 shared JS, MarkDown rendering, checks before commit."
tags: [conventions, common]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/
    title: "Source code"
---
When making changes to files in `common/`, adhere strictly to the following guidelines:

1. **Transaction Safety:** Use `SaveHelper::save()` or explicit DB transactions when updating multiple models across gameplay managers (e.g., updating player HP, adding items, and logging quest progress).
2. **Localization Category Compliance:** Place new translation messages in the appropriate category file (`app.php`, `game.php`, `guest.php`, `lobby.php`). Ensure all user-facing strings use `Yii::t('app/...', '...')`.
3. **Pure JS Standard for Shared Scripts:** Shared JavaScript files in `common/web/js/` must strictly use standard ES6+ pure JavaScript (no jQuery dependencies).
4. **Markdown Syntax Parsing:** Always use `common\widgets\MarkDown::widget()` to render user-generated or story content containing custom tags (`++`, `--`, `§§`).
5. **Static Analysis & Unit Testing:** Before committing changes in `common/`, run PHPStan (`vendor/bin/phpstan analyse`) and Codeception unit tests (`vendor/bin/codecept run unit`) to ensure zero regressions.
