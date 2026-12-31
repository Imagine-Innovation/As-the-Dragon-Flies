---
type: Architecture Note
title: "Common (shared core)"
description: "Shared core of the platform: gameplay managers, real-time events, context, i18n, 118 Active Record models, helpers, widgets and shared web assets."
tags: [architecture, common]
status: stable
generated: { by: vibe-code/1.0, at: 2026-12-31T19:50:51+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/
    title: "Source code"
---
## Key Responsibilities & Subsystems
* **Shared Gameplay Core (`common/components/gameplay/`):** Encapsulates turn-based RPG mechanics, quest progression, action and outcome evaluation, character stat calculations, tavern room management, and player chat.
* **Real-Time Event Framework (`common/models/events/`):** Defines real-time event payloads (`GameActionEvent`, `NextTurnEvent`, `NextMissionEvent`, `GameOverEvent`, `SendingMessageEvent`) persisted as `notification` rows and delivered to clients through HTTP long polling (`EventWaiter`).
* **Centralized State & Session Management (`ContextManager`):** Coordinates user identity, selected player character, active quest state, session UUID, and language preferences across requests and AJAX calls.
* **Localization Engine (`LanguageSelector` & `common/messages/`):** Manages multi-language translations ('en' and 'fr') using Yii2's `PhpMessageSource` with a centralized category mapping in `common/config/main.php`.
* **ActiveRecord Data Layer (`common/models/`):** Provides ORM definitions and validation logic for over 90 relational tables encompassing campaign authoring, gameplay state, character equipment, user roles, and system event logging.
* **Shared Web Assets & Theme (`common/web/`):** Hosts the primary system stylesheet (`dragon-lite.css`), custom WYSIWYG editor script (`simple-rich-text.js`), pure ES6 client library (`core-library.js`), icon fonts, and typography.
* **Shared UI Widgets & Text Parsing (`common/widgets/` & `RichTextHelper`):** Offers custom widgets for Markdown parsing (`MarkDown`), WYSIWYG editing (`SimpleRichText`), action button formatting (`ActionButtons`), and AJAX container wrappers.

# Directory Structure & File Map

```
common/
├── components/                       # Shared application components & services
│   ├── gameplay/                     # Core RPG gameplay engines & state managers
│   │   ├── ActionManager.php         # Action availability, eligibility & reply tree evaluation
│   │   ├── BaseManager.php           # Abstract base class for gameplay managers
│   │   ├── ChatManager.php           # Quest & lobby chat message processing
│   │   ├── OutcomeManager.php        # Outcome application (XP, items, damage, status, mission jumps)
│   │   ├── PlayerManager.php         # Player creation, stat updates, AC calculation, ability modifiers
│   │   ├── QuestManager.php          # Quest lifecycle, mission transitions & turn rotation
│   │   └── TavernManager.php         # Tavern table/room creation & player joining/leaving
│   ├── AccessRightsManager.php       # Role-based access control checking (`is_admin`, `is_designer`, `is_player`)
│   ├── AjaxRequest.php               # Standardized AJAX response payload generator
│   ├── AppStatus.php                 # Enum defining quest/session statuses (WAITING, PLAYING, ENDED, TERMINATED)
│   ├── ContextManager.php            # Global application state initializer (User, Player, Quest, Language)
│   ├── LanguageSelector.php          # Language detection, fallback & cookie persistence
│   ├── NarrativeComponent.php        # Narrative/story helper wrapper
│   └── Shopping.php                  # Shop item purchasing & inventory endowment
├── config/
│   ├── bootstrap.php                 # Global path aliases (`@common`, `@frontend`, `@backend`, `@console`)
│   ├── main.php                      # Centralized component configuration (i18n, cache, log)
│   ├── params.php                    # Shared configuration parameters
│   └── test.php                      # Test configuration overrides
├── helpers/                          # Shared utility & static helper classes
│   ├── ActionButtonsConfig.php       # Action button styling & configuration
│   ├── AjaxHelper.php                # AJAX request parameter validation (int/bool parsing for POST and GET)
│   ├── DateTimeHelper.php            # Date/time formatting & timezone utilities
│   ├── DebugHelper.php               # Debug logging & execution profiling helpers
│   ├── DiceRoller.php                # Dice rolling mechanics (e.g. 1d20+2, 2d6)
│   ├── FileHelper.php                # File system operations & image path resolution
│   ├── FindModelHelper.php           # Safe ActiveRecord find-or-fail retrieval
│   ├── ItemHelper.php                # Equipment, body zone slotting & item attributes
│   ├── JsonHelper.php                # JSON encoding/decoding wrappers with error handling
│   ├── LanguageHelper.php            # Language list & locale utilities
│   ├── MergeHelper.php               # Array merging utilities
│   ├── ModelHelper.php               # Model error aggregation & attribute manipulation
│   ├── PayloadHelper.php             # Event payload builder utilities
│   ├── RichTextHelper.php            # Markdown & custom text tag sanitization / caching
│   ├── SaveHelper.php                # Safe transaction-wrapped model saving
│   ├── SpecialCheckBox.php           # Special form checkbox renderer
│   ├── Status.php                    # Status helper class
│   ├── StoryNeededClass.php          # Story requirements helper
│   ├── StoryPlayers.php              # Story player constraints helper
│   ├── UserErrorMessage.php          # Formatted user error messaging
│   ├── Utilities.php                 # UUID generation, random string generator & general helpers
│   └── WebResourcesHelper.php        # Resource URL resolver
├── messages/                         # Centralized i18n translation catalogs
│   ├── en/                           # English translations (`app.php`, `game.php`, `guest.php`, `lobby.php`, `error.php`)
│   └── fr/                           # French translations (`app.php`, `game.php`, `guest.php`, `lobby.php`, `error.php`)
├── models/                           # Shared ActiveRecord models & Form models
│   ├── events/                       # Real-time game event payload definitions
│   │   ├── Event.php                 # Base abstract event class
│   │   ├── EventFactory.php          # Factory method for creating event instances from arrays/types
│   │   ├── GameActionEvent.php       # Action evaluation event (outcomes, damage, logs)
│   │   ├── GameOverEvent.php         # Quest completion or party wipe event
│   │   ├── NextMissionEvent.php      # Mission transition event
│   │   ├── NextTurnEvent.php         # Turn rotation event
│   │   ├── PlayerJoiningEvent.php    # Player table join event
│   │   ├── PlayerQuittingEvent.php   # Player table leave event
│   │   ├── QuestStartingEvent.php    # Quest start event
│   │   └── SendingMessageEvent.php   # Chat message broadcast event
│   ├── Ability.php                   # D&D Ability scores (STR, DEX, CON, INT, WIS, CHA)
│   ├── Action.php                    # Mission actions & decision nodes
│   ├── Chapter.php                   # Story chapters
│   ├── CharacterClass.php            # RPG Character classes (Fighter, Wizard, Rogue, etc.)
│   ├── Item.php                      # Inventory & equipment items
│   ├── Mission.php                   # Mission steps & encounters
│   ├── Outcome.php                   # Action evaluation outcomes
│   ├── Player.php                    # Player character state & attributes
│   ├── Quest.php                     # Quest game instance
│   ├── QuestLog.php                  # Historical log of turn actions and outcomes
│   ├── QuestProgress.php             # Active quest mission state
│   ├── Race.php                      # RPG Character races (Human, Elf, Dwarf, etc.)
│   ├── Story.php                     # Campaign story definition
│   ├── User.php                      # User account model (`is_admin`, `is_designer`, `is_player`)
│   └── ...                           # (~90 total ActiveRecord models for campaign content & game state)
├── web/                              # Shared CSS, JS, fonts, and images
│   ├── css/
│   │   ├── dev-icons.css             # Developer / UI icon styles
│   │   ├── dragon-lite.css           # Core theme stylesheet (15 design system sections)
│   │   ├── fonts.css                 # Font-face declarations (Berenika, etc.)
│   │   └── icons.css                 # Application icon set
│   └── js/
│       ├── core-library.js           # ES6 Core JS library (`CoreLibrary`, `DOMUtils`, `AjaxUtils`, `ToastManager`, etc.)
│       └── simple-rich-text.js       # WYSIWYG editor class (`SimpleRichTextEditor`)
└── widgets/                          # Custom UI widgets
    ├── ActionButtons.php             # Configurable action button group
    ├── AjaxContainer.php             # Wrapper for AJAX-updated container blocks
    ├── Alert.php                     # Flash alert notification widget
    ├── Button.php                    # Custom styled button widget
    ├── CheckBox.php                  # Custom checkbox control widget
    ├── MarkDown.php                  # Server-side Markdown parser widget with custom tag support
    ├── ModalDesc.php                 # Modal description renderer
    ├── Pagination.php                # Custom styled pagination control
    ├── RecordCount.php               # Data table record counter display
    ├── TableFilter.php               # AJAX table filter controls (value filter + search submit)
    └── SimpleRichText.php            # Rich text editor widget wrapper
```

> **Also in the code:** `common/components/gameplay/`: `CombatManager.php`, `EventWaiter.php`; `common/helpers/`: `LevelHelper.php`, `LocalizeMessageHelper.php`; `common/web/js/`: `table-filter.js`; `common/web/css/`: `dev-fonts.css`; `common/messages/en/`: `item.php`.

# Global configuration (`common/config/main.php`)
- **`db`:** `enableSchemaCache` (3600 s) and persistent PDO connections, because long polling issues many requests per player; after a schema change run `php yii cache/flush-all`.
- **`cache`:** `yii\caching\FileCache`.
- **`log`:** `FileTarget` for `error`, `warning` and `info` to `@runtime/logs/console.log`.
- **`i18n`:** see [localization](/architecture/i18n.md).

# Related concepts
- [Context manager](/architecture/context-manager.md) · [Access control](/architecture/access-control.md) · [Gameplay engine](/architecture/gameplay-engine.md) · [Real-time events](/architecture/real-time-events.md)
- [Common widgets](/architecture/common-widgets.md) · [Client JS library](/architecture/client-js-library.md) · [Domain model](/domain/model-overview.md) · [Design system](/design-system/index.md)
- Coding rules for this folder: [common code conventions](/conventions/common-code.md)
