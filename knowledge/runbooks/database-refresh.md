---
type: Runbook
title: "Database refresh and test database"
description: "Windows scripts that back up a database and recreate the test database (SetTestDB.cmd) or restore a backup (RestoreDB.cmd)."
tags: [runbook, database, tests]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../SetTestDB.cmd
    title: "Source code"
  - id: c2
    resource: ../../RestoreDB.cmd
    title: "Source code"
---

> The scripts contain machine-specific paths and database user settings: adapt them locally, never commit credentials.

# SetTestDB.cmd [source_db] [target_db]
1. If `source_db` is given: `mysqldump` it to a temporary dump, skipping `access_log` data.
2. Drop `target_db` (default `dnd_test`).
3. Create it with `utf8mb4` / `utf8mb4_unicode_ci`.
4. Import the dump (the fresh one, or a fallback backup file when no source is given).

# RestoreDB.cmd [target_db]
Drops and recreates `target_db` (default `dnd_test`), then imports the matching backup file `Backup-<target_db>.sql`.

# Other environments
Equivalent shell commands:
```bash
mysqldump -u <user> -p -c <source_db> --ignore-table-data=<source_db>.access_log > dump.sql
mysql -u <user> -p -e "DROP DATABASE IF EXISTS <target>; CREATE DATABASE <target> CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u <user> -p <target> < dump.sql
```
