---
type: Runbook
title: "Troubleshooting"
description: "Common problems and their fixes, including missing PHP, PHPStan or Codeception binaries."
tags: [runbook, troubleshooting]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

| Symptom | Cause | Fix |
|---|---|---|
| `php: command not found`, no `sudo` | Sandboxed environment | [User-space PHP install](/runbooks/local-setup.md) |
| `vendor/bin/phpstan` missing | Dependencies not installed or binary unavailable | Run `composer install`; otherwise check types manually against `phpstan.neon` |
| `vendor/bin/codecept` / `phpunit` missing | Dependencies not installed | Run `composer install`; otherwise validate business logic with PHP CLI or native verification scripts |
| PHPStan runs out of memory | Large file set | Add `--memory-limit=1G` |
| New column or table not seen by the app | Schema cache (`enableSchemaCache`, 1 h) | `php yii cache/flush-all` |
| Requests take seconds to connect to the database | `localhost` tries IPv6 loopback first | Use `127.0.0.1` in the DSN; persistent PDO is already enabled |
| Game page slow or stuck | Session file lock held during long polling | Keep long-polling actions short and close the session early [TO CONFIRM] |
| Game page shows the quest summary at once | Quest already over (`questOver` flag) | Expected behavior, see [real-time events](/architecture/real-time-events.md) |
