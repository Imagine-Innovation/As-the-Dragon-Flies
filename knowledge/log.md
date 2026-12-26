# Project Memory Update Log

## 2026-12-26
* **Update**: Fix missing AUTO_INCREMENT on player.id column causing duplicate entry errors, add migration and update schema documentation in [player](/domain/tables/player.md) (vibe/fix-player-auto-increment).

## 2026-12-22
* **Update**: Add UUIDv7 generation for players with migration, UUID-based player routes with numeric ID fallback, and knowledge updates in [player](/domain/tables/player.md), [backend](/architecture/backend.md), [frontend](/architecture/frontend.md), [console](/architecture/console.md), and [common widgets](/architecture/common-widgets.md) (vibe/player-uuid-99d4e8).
* **Update**: Preserve pre-existing user UUID schema objects during migration rollback in [console](/architecture/console.md) (vibe/user-uuid-f93dd2).
* **Update**: Normalize UUID casing during the user backfill to support case-insensitive database collations in [console](/architecture/console.md) (vibe/user-uuid-f93dd2).
* **Update**: Preserve legacy numeric quest-ID fallback while generating UUID URLs in [VTT](/architecture/frontend-vtt.md) (vibe/user-uuid-f93dd2).
* **Update**: Document UUID-based backend user routes and the user UUID backfill migration in [backend](/architecture/backend.md) and [console](/architecture/console.md) (vibe/user-uuid-f93dd2).
* **Update**: Document creation-only UUIDv7 generation for users in [user](/domain/tables/user.md) (vibe/user-uuid-f93dd2).
* **Update**: Document UUIDv7 generation for quests in [quest](/domain/tables/quest.md) (vibe/user-uuid-f93dd2).
* **Update**: Document UUID-based VTT routes and shared user links in [VTT](/architecture/frontend-vtt.md) and [common widgets](/architecture/common-widgets.md) (vibe/user-uuid-f93dd2).

## 2026-12-10
* **Creation**: Initial project memory: [project](/project/), [architecture](/architecture/), [domain](/domain/) (118 [tables](/domain/tables/), [AppStatus](/domain/app-status.md)), [conventions](/conventions/) including [knowledge base maintenance](/conventions/memory-maintenance.md), [design system](/design-system/index.md), [decisions](/decisions/) ADR-0001 to ADR-0004, [runbooks](/runbooks/) and [references](/references/).
