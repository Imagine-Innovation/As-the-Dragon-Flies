---
type: Runbook
title: "Deployment"
description: "Production release steps for the application."
tags: [runbook, deploy]
status: draft
generated: { by: human:CHANGEME, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Steps
1. [TO COMPLETE]
2. `php init --env=Production --overwrite=n`
3. `composer install --no-dev --optimize-autoloader`
4. `php yii migrate --interactive=0`
5. [TO COMPLETE: clear cache, restart PHP-FPM / containers]

# Rollback
- [TO COMPLETE]
