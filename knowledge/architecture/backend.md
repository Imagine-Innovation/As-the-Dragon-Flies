---
type: Architecture Note
title: "Backend (admin and authoring)"
description: "Administration and campaign-authoring application: story, chapter, mission and RPG entity CRUD, KPI dashboard and database monitoring."
tags: [architecture, backend]
status: stable
generated: { by: vibe/1.0, at: 2026-12-31T19:50:51+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../backend/
    title: "Source code"
---
## Key System Capabilities
* **Campaign & Content Authoring:** Full CRUD management for Stories, Chapters, Missions, Actions, Spells, Items, Races, and Character Classes.
* **Role-Based Access Control (RBAC) & Permission Engine:** Fine-grained access control managed via `AccessRightsManager` checking permissions based on `User` properties (`is_admin`, `is_designer`).
* **Database Performance Monitoring System (`DbMonitor`):** Multi-driver database performance analyzer (MySQL, SQLite, PostgreSQL, SQL Server) providing slow query execution statistics, EXPLAIN plan inspections, index recommendations, and activity visualization widgets.
* **Real-time KPI & Analytics Dashboard:** Live updates for active game sessions, user registrations, quest progress, top players, and system activity using `DashboardManager` and AJAX polling.
* **WYSIWYG Rich Text Content Pipeline:** Native integration with `SimpleRichTextEditor` supporting custom markup extensions (e.g. Scroll `++`, Dwarvish `--`, and Scroll Blocks `§§`) matching frontend rendering capabilities.

# Directory Structure & File Map

```
backend/
├── assets/
│   └── AppAsset.php                  # Primary AssetBundle registering CSS, JS, and CDN dependencies
├── components/
│   ├── drivers/                      # Database monitoring drivers (MysqlDriver, SqliteDriver, etc.)
│   └── DbMonitorManager.php          # Database monitoring manager abstraction
├── config/
│   ├── bootstrap.php                 # Backend bootstrap configuration
│   ├── main.php                      # Main backend application configuration
│   ├── params.php                    # Backend specific parameters
│   └── test.php                      # Codeception test configuration
├── controllers/
│   ├── AccessRightController.php     # User role & permission management
│   ├── ChapterController.php         # Campaign chapter management
│   ├── CharacterClassController.php  # RPG class stats & requirements
│   ├── DbMonitorController.php       # Database query analytics & performance tools
│   ├── ImageController.php           # Asset image uploading & library management
│   ├── ItemController.php            # Game items, equipment & stat attributes
│   ├── KpiController.php             # System KPI data endpoint for dashboard
│   ├── MissionController.php         # Quest mission steps, actions & outcomes
│   ├── PlayerController.php          # Character inspection & top player rankings
│   ├── RaceController.php            # RPG race stats & traits
│   ├── SearchController.php          # Global administrative entity search
│   ├── SiteController.php            # Admin login, home dashboard, design tokens (fonts/colors/icons)
│   ├── SpellController.php           # Magic spells & abilities
│   ├── StoryController.php           # Main campaign story arcs & publishing
│   └── UserController.php            # Admin user accounts & UUID-based account routes
├── models/
│   └── DbMonitor.php                 # Model for DB monitoring queries & thresholds
├── tests/                            # Codeception backend test suites (unit, functional)
├── views/
│   ├── access-right/                 # Access rights matrix & user assignment views
│   ├── chapter/                      # Chapter CRUD & mission linking views
│   ├── character-class/              # Character class editor
│   ├── db-monitor/                   # DB performance monitoring, query explain & suggestions
│   ├── image/                        # Image gallery & upload forms
│   ├── item/                         # Item inventory & stat assignment
│   ├── layouts/                      # Main admin layout (`main.php`, `blank.php`, `left-menu.php`)
│   ├── mission/                      # Mission flow, action tree & outcome builder
│   ├── player/                       # Character sheet inspection & top 10 tables
│   ├── race/                         # Race traits & modifier management
│   ├── site/                         # Main dashboard, login, icon/font design guides
│   ├── spell/                        # Spell catalog management
│   ├── story/                        # Story tree, chapter outline & story publishing
│   └── user/                         # User administration forms
├── web/
│   ├── css/
│   │   └── site.css                  # Administrative layout styling & utilities (`.flex-grow-min-0`)
│   └── js/
│       ├── dashboard.js              # `DashboardManager` class for live KPI & active quest updates
│       └── search-select.js          # Searchable dropdown & quick selection helper
└── widgets/
    ├── views/                        # Widget view templates
    ├── ActivityGraph.php             # Database activity visualizer widget
    ├── DbMonitorExplainPlan.php      # SQL EXPLAIN output renderer
    ├── DbMonitorSuggestion.php       # Database optimization suggestions widget
    ├── DbMonitorTopQueries.php       # Top slow/frequent queries table widget
    ├── ItemTable.php                 # Reusable item list table widget
    └── Kpi.php                       # Dashboard KPI metric widget
```

> **Also in the code:** `backend/helpers/`: `DbMonitorHelper.php`, `ExplainPlanHelper.php`, `KpiHelper.php`; `backend/web/js/`: `access-right.js`.

## User and player administration routes
`UserController` uses the `uuid` route parameter for `view`, `delete`, `validate`, and `restore`, and resolves users through `user.uuid`. `PlayerController` uses the `uuid` route parameter for `view`, `update`, `delete`, `validate`, and `restore`, and resolves players through `player.uuid`. A `resolveIdentifier()` helper falls back to the legacy `id` query parameter when `uuid` is absent, looking up the player to obtain its UUID. Authentication identity and internal role AJAX lookups continue to use numeric IDs.

## AJAX parameter validation
Backend AJAX controllers use `common\helpers\AjaxHelper` (`getPostedInt`, `getPostedBool`, `getQueryInt`) to validate integer and boolean POST/GET parameters instead of raw `post()`/`get()` calls with `(int)` casts. Invalid parameters return a JSON error response.

# Core Campaign & Content Management Controllers

The backend primary responsibility is campaign creation and entity administration.

```
                    +------------------------------------+
                    |        StoryController.php         |
                    |   (Campaign Story Arc Management)  |
                    +------------------------------------+
                                      |
                                      v
                    +------------------------------------+
                    |        ChapterController.php       |
                    |   (Story Chapters & Sequencing)    |
                    +------------------------------------+
                                      |
                                      v
                    +------------------------------------+
                    |        MissionController.php       |
                    | (Missions, Actions & Outcome Trees)|
                    +------------------------------------+
```

## Campaign Hierarchy & Authoring Flow
1. **Stories (`StoryController`):** Manages top-level campaigns. Stories link to language choices ('en', 'fr') and set minimum recommended levels.
2. **Chapters (`ChapterController`):** Divides stories into sequential chapters (`chapter_order`).
3. **Missions & Actions (`MissionController`):** Defines mission encounters, dialogue actions, decision branches, and outcomes. Outcome management allows attaching item rewards, experience, stat checks, and mission branch transitions (`next_mission_id`).

## RPG Entity Management
* **Item Management (`ItemController`):** Inventory item catalog with stat modifiers (AC, damage, weight, cost, body zone assignments). Uses `ItemTable` widget for filtering and selection.
* **Spells (`SpellController`):** Spell definitions, level requirements, damage dice, and saving throw attributes.
* **Races & Character Classes (`RaceController`, `CharacterClassController`):** Race traits, ability score modifiers, hit dice, and starting gear defaults.

# Key Widgets & UI Integration

## Layout & Responsive Shell (`backend/views/layouts/main.php`)
* **Flexible Main Content Area:** Employs the utility class `.flex-grow-min-0` (`flex-grow: 1; min-width: 0;` defined in `backend/web/css/site.css`) on the main container to prevent wide tables or code blocks from overflowing horizontally.
* **Mobile Navigation Offcanvas:** Clones main navigation links (`#mainNavContent`) into a mobile-friendly Bootstrap offcanvas sidebar (`#mobileSidebar`).
* **Sidebar Manual Shrink:** Toggleable side navigation (`#sidebarToggle`) supporting compact mode (`.manual-shrink`).

## Administrative Widgets
* `Kpi`: Widget displaying real-time metric counters (e.g. Active Users, Total Quests, Active Games, Completed Stories). Updated via AJAX by `DashboardManager`.
* `ItemTable`: Reusable data grid widget for browsing and selecting items in forms.
* `Alert`: System flash message container for success, warning, and error alerts.

# Client-Side JavaScript Architecture (`backend/web/js/`)

## Dashboard Manager (`backend/web/js/dashboard.js`)
`DashboardManager` coordinates live administrative updates on the homepage dashboard:
* **KPI Polling (`updateKpis`):** Periodically requests `kpi/update` via `AjaxUtils.request` (default 60s) and updates KPI DOM elements.
* **Active Quests Refresh (`updateActiveQuests`):** Polls `site/ajax-active-quests` (default 300s) to update active game sessions table `#activeQuestsTable`.
* **Top 10 Players Refresh (`updateTop10Players`):** Polls `player/ajax-top10` to update high score leaderboards `#top10PlayersTable`.

## Core Asset Dependencies (`backend/assets/AppAsset.php`)
* CSS Assets: `/common/web/css/icons.css`, `/common/web/css/fonts.css`, `/common/web/css/dragon-lite.css`, `css/site.css`, `/common/web/css/dev-icons.css`.
* JS Assets: `/common/web/js/core-library.js`, `/common/web/js/simple-rich-text.js`, `js/dashboard.js`, `js/search-select.js`.
* Dependencies: `yii\web\YiiAsset`, `yii\bootstrap5\BootstrapAsset`.

# Related concepts
- [Database monitoring](/architecture/backend-db-monitor.md) · [Access control](/architecture/access-control.md) · [Domain model](/domain/model-overview.md)
- Coding rules: [backend code conventions](/conventions/backend-code.md)
