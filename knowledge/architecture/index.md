# Architecture

* [Overview](overview.md) - Repository structure and application responsibilities
* [Configuration and environments](config-environments.md) - environments/, php init, local files, app ids, params

# Applications

* [Common](common.md) - Shared core: managers, events, context, models, helpers, widgets, assets
* [Frontend](frontend.md) - Player application: VTT, character builder, shop, tavern
* [Backend](backend.md) - Admin and campaign authoring, KPI dashboard
* [Console](console.md) - Migrations; no custom command yet

# Subsystems

* [Context manager](context-manager.md) - Session state: user, player, quest, language
* [Access control](access-control.md) - Role flags, access_right rules, cookies and CSRF
* [Gameplay engine](gameplay-engine.md) - Quest, action, outcome, player, combat, tavern and chat managers
* [Real-time events](real-time-events.md) - notification rows and HTTP long polling
* [Localization](i18n.md) - en/fr catalogs and language selection
* [Client JS library](client-js-library.md) - core-library.js and shared scripts
* [Common widgets](common-widgets.md) - MarkDown, SimpleRichText, TableFilter and others
* [Virtual table top](frontend-vtt.md) - game/view screen and action flow
* [Equipment paperdoll](frontend-equipment.md) - SVG body zones and equip/disarm
* [Database monitoring](backend-db-monitor.md) - DbMonitor drivers and widgets
