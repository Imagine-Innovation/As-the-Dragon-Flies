---
type: Architecture Note
title: "Client JS core library"
description: "Pure ES6 shared client library core-library.js (CoreLibrary, Logger, DOMUtils, AjaxUtils, ToastManager, LanguageManager, TableManager…) plus table-filter.js and simple-rich-text.js."
tags: [architecture, javascript]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/web/js/
    title: "Source code"
---
`core-library.js` is written in pure ES6 JavaScript without jQuery dependencies for core network/DOM operations, serving as the foundational client utility layer.

## Key Class Modules
* **`CoreLibrary`:** Initializes CSRF tokens (`CONFIG.CSRF_TOKEN`) and AJAX root URLs.
* **`Logger`:** Configurable logging levels (`CONFIG.LOG_LEVEL`) with stack trace caller extraction.
* **`DOMUtils`:** Standardized DOM inspection helpers (`exists()`, `getParam()`). Supports `.val()` for form inputs and `.html()` for standard containers.
* **`AjaxUtils`:** Centralized wrapper over `fetch` / standard AJAX requests. Sets `X-CSRF-Token` headers and handles JSON responses cleanly.
* **`ToastManager`:** Integrates directly with Bootstrap 5 Toast instances (`new bootstrap.Toast()`) to display dynamic server notifications.
* **`LanguageManager`:** Triggers language switches via `user/ajax-set-language`.
* **`TableManager`:** Handles generic paginated AJAX data tables.
* **`ActionButtonManager`:** Automatically binds click events on `[id^="actionButton-"]` buttons.

# Other shared scripts (`common/web/js/`)
- `table-filter.js`: `TableFilterManager` AJAX table loader used by the [TableFilter widget](/architecture/common-widgets.md).
- `simple-rich-text.js`: `SimpleRichTextEditor`, see [rich text editor](/design-system/rpg-elements/rich-text-editor.md).

Rule: shared scripts are pure ES6+, no jQuery ([common code](/conventions/common-code.md)).
