---
type: Architecture Note
title: "Database monitoring (DbMonitor)"
description: "Multi-driver database performance toolkit in the backend: slow queries, EXPLAIN plans, index suggestions and activity graphs."
tags: [architecture, backend, database, monitoring]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../backend/components/DbMonitorManager.php
    title: "Source code"
  - id: code2
    resource: ../../backend/controllers/DbMonitorController.php
    title: "Source code"
---
The backend features a dedicated performance monitoring and diagnostics toolkit located in `backend/components/DbMonitorManager.php` and `backend/controllers/DbMonitorController.php`.

## Multi-Driver Support
`DbMonitorManager` detects the underlying database connection DSN and delegates execution to driver implementations:
* `MysqlDriver`: Queries `information_schema` and `performance_schema` for slow queries, missing indexes, and buffer pool stats.
* `SqliteDriver`: Analyzes `sqlite_master`, PRAGMA statistics, and page count metrics.
* `PostgresDriver` & `SqlServerDriver`: Driver adapters for PostgreSQL and Microsoft SQL Server monitoring.

## Performance & Diagnostics Widgets
* `DbMonitorTopQueries`: Renders query execution counts, average runtime, and peak memory usage.
* `DbMonitorExplainPlan`: Formats and renders raw SQL `EXPLAIN` query execution plans.
* `DbMonitorSuggestion`: Generates automated recommendations (e.g., missing index warnings, table scan detection).
* `ActivityGraph`: Visualizes database read/write throughput and query execution spikes over time.

Drivers present: `DriverInterface`, `MySQLDriver`. Helpers: `DbMonitorHelper`, `ExplainPlanHelper`, `KpiHelper`. Storage: [db_monitor](/domain/tables/db_monitor.md).
