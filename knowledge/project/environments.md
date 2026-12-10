---
type: Reference
title: "Environments"
description: "Main development on Windows (XAMPP-style PHP + MariaDB); Docker and Vagrant files are Yii template defaults; no production setup documented."
tags: [project, environments]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../docker-compose.yml
    title: "Source code"
  - id: c2
    resource: ../../Vagrantfile
    title: "Source code"
  - id: c3
    resource: ../../RestoreDB.cmd
    title: "Source code"
  - id: c4
    resource: ../../SetTestDB.cmd
    title: "Source code"
---

> No secrets here: the passwords in `docker-compose.yml` are template defaults and must not be reused.

| Environment | How | Notes |
|---|---|---|
| Local Windows | PHP + MariaDB from an XAMPP-style install (`mysql`/`mysqldump` in the MariaDB `bin` folder), `php yii serve` | Database scripts `RestoreDB.cmd`, `SetTestDB.cmd`, `rotate-logs.cmd` are Windows batch files with machine-specific paths |
| Agent sandbox | PHP 8.4 installed in user space | [local setup](/runbooks/local-setup.md) |
| Docker | `docker-compose.yml`: frontend on port 20080, backend on 21080 (`yiisoftware/yii2-php:8.1-apache`), `mysql:5.7` | Template defaults; versions older than the target stack |
| Vagrant | `Vagrantfile` (`bento/ubuntu-18.04`), `vagrant/` provisioning | Template defaults |
| Test database | `yii2advanced_test` by default; scripts use `dnd_test` | [database refresh](/runbooks/database-refresh.md) |
| Production | [TO COMPLETE] | [deployment](/runbooks/deploy.md) |

See [configuration and environments](/architecture/config-environments.md).
