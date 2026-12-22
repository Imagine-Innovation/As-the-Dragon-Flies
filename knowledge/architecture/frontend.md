---
type: Architecture Note
title: "Frontend (player application)"
description: "Player application: virtual table top, character builder, shop, tavern and chat, with per-controller script loading."
tags: [architecture, frontend]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../frontend/
    title: "Source code"
---
## Key System Capabilities
* **Virtual Table Top (VTT):** Turn-based interactive game view (`r=game/view`) providing real-time gameplay, mission tracking, action evaluation, and dynamic dialogue rendering.
* **Real-time Synchronization:** HTTP long polling via `NotificationClient` and the `quest/ajax-wait-events` endpoint (server-side wait loop in `EventWaiter`).
* **Interactive Equipment & SVG Body Paperdoll:** Dynamic equipment visualizer (`EquipmentHandler`) with clickable SVG body zones (head, chest, hands) updating in real-time.
* **Character Builder:** Multi-step wizard (`r=player-builder/*`) allowing character creation, race/class selection, ability generation, skills, and equipment endowment.
* **Shop & Cart System:** Shop interface (`r=player-cart/*`) for purchasing items and managing inventory.
* **Localization & Theme System:** Full English and French localization via `LanguageSelector` and unified dark fantasy theme styling defined in `common/web/css/dragon-lite.css` and `frontend/web/css/vtt.css`.

# Directory Structure & File Map

```
frontend/
├── assets/
│   └── AppAsset.php                  # Primary AssetBundle registering CSS/JS dependencies
├── config/
│   ├── bootstrap.php                 # App bootstrap script
│   ├── main.php                      # Application configuration (components, assetManager, handlers)
│   ├── params.php                    # Frontend specific parameters
│   └── test.php                      # Codeception test configuration
├── controllers/
│   ├── GameController.php            # VTT gameplay AJAX endpoints, mission/action transitions, dialogue
│   ├── ItemController.php            # Item detail views and image management
│   ├── PlayerBuilderController.php   # Character creation wizard and AJAX steps (UUID routes for update/view)
│   ├── PlayerCartController.php      # Shop catalog and purchasing cart
│   ├── PlayerController.php          # Character sheet, stats, and history (UUID routes for view/update/validate/set-current)
│   ├── PlayerItemController.php      # Equipment management and body zone equipping/disarming
│   ├── QuestController.php           # Quest lobby, tavern, summary, and chat messages
│   ├── SiteController.php            # Authentication (login/signup), lobby dashboard, guest page
│   ├── StoryController.php           # Story catalog and overview
│   ├── UserController.php             # User profile and language selection
│   └── WizardController.php          # Alternative wizard steps
├── helpers/
│   └── Caligraphy.php                # Font helper functions
├── models/                           # Form models (Signup, Login, Password Reset, Image Upload)
├── tests/                            # Codeception test suites (unit, functional, acceptance)
├── views/
│   ├── game/                         # VTT view templates (`view.php`, AJAX snippets, modals)
│   ├── item/                         # Item detail views
│   ├── layouts/                      # App layouts (`main.php`, `game.php`, contents/, snippets/)
│   ├── player/                       # Character sheet snippets (abilities, combat stats, skills, equipment)
│   ├── player-builder/               # Character creation wizard steps
│   ├── player-cart/                  # Shop catalog and cart snippets
│   ├── player-item/                  # Inventory & equipment pack snippets
│   ├── quest/                        # Tavern, lobby, chat snippets, quest summaries
│   ├── site/                         # Guest landing, lobby dashboard, login/signup forms
│   ├── story/                        # Story cards and index
│   ├── user/                         # Profile management
│   └── wizard/                       # Helper wizard AJAX views
└── web/
    ├── css/
    │   └── vtt.css                   # Layout grid, turn bar, side panels, and VTT responsive design
    ├── js/
    │   ├── chart-drawer.js           # Ability score chart renderer
    │   ├── equipment-manager.js      # `EquipmentHandler` class (SVG zones & item equipment)
    │   ├── player-builder.js         # Character builder client script
    │   ├── player-item-manager.js    # Item table manager
    │   ├── quest-events.js           # `NotificationClient` long polling event handler & audio trigger
    │   ├── quest-game.js             # `VirtualTableTop` class (VTT mechanics & state sync)
    │   ├── quest-tavern.js           # Tavern lobby client script
    │   └── shop-manager.js           # Shop and cart manager
    └── offline/                      # Offline fallback assets (Bootstrap 5, jQuery, FontAwesome)
```

## Player routes use UUID
`PlayerController` and `PlayerBuilderController` use the `uuid` route parameter for `view`, `update`, `validate`, and `set-current`, resolving players through `player.uuid`. A `resolveIdentifier()` helper falls back to the legacy `id` query parameter when `uuid` is absent, looking up the player to obtain its UUID. Internal AJAX calls and session context continue to use numeric IDs.

## Shared Global Assets (`common/web/`)
* `common/web/js/core-library.js`: Core client utilities (`CoreLibrary`, `Logger`, `DOMUtils`, `AjaxUtils`, `ToastManager`, `LanguageManager`, `TableManager`, `UserManager`, `ActionButtonManager`, `LayoutInitializer`).
* `common/web/js/simple-rich-text.js`: WYSIWYG editor class (`SimpleRichTextEditor`) handling custom scroll blocks (`§§`), Dwarvish (`--`), and Scroll (`++`) text classes without jQuery dependencies.
* `common/web/css/dragon-lite.css`: Primary theme stylesheet structured into 15 logical sections, see the [design system](/design-system/stylesheets.md).

> **Also in the code:** `frontend/components/`: `BuilderComponent.php`, `Inventory.php`.

# Script Pipeline & Initialization Pattern

Scripts are loaded dynamically per controller/action in `frontend/views/layouts/snippets/javascript.php` and initialized via template snippets in `frontend/views/layouts/snippets/js/`:

```php
// Example script resolution in javascript.php
$javascriptLibraries = match ($controllerId) {
    'player-builder' => ['player-builder', 'chart-drawer'],
    'player-cart'    => ['shop-manager'],
    'quest'          => ['quest-tavern', 'quest-events'],
    'game'           => ['quest-game', 'quest-events', 'equipment-manager'],
    'player-item'    => ['player-item-manager'],
    default          => []
};
```

On page load (`$(document).ready`), global instances are initialized:
```javascript
vtt = new VirtualTableTop();
vtt.init();

notificationClient = new NotificationClient(url, playerId, playerName, avatar, questId, questName, vtt);
notificationClient.init();

equipmentHandler = new EquipmentHandler();
equipmentHandler.init(playerId, document.getElementById('equipmentSvg'));
```

# Related concepts
- [VTT](/architecture/frontend-vtt.md) · [Equipment paperdoll](/architecture/frontend-equipment.md) · [Real-time events](/architecture/real-time-events.md) · [Access control](/architecture/access-control.md)
- Look and feel: [design system](/design-system/index.md) (`common/web/css/dragon-lite.css`) and [VTT layout](/design-system/vtt-layout.md) (`frontend/web/css/vtt.css`)
- Coding rules: [frontend code conventions](/conventions/frontend-code.md)
