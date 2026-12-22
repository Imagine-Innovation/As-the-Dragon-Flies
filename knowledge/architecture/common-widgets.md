---
type: Architecture Note
title: "Common widgets"
description: "Shared Yii2 widgets: MarkDown with RPG tags, SimpleRichText editor, TableFilter, ActionButtons, AjaxContainer and others."
tags: [architecture, widgets]
status: stable
generated: { by: vibe/1.0, at: 2026-12-22T08:27:45+00:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/widgets/
    title: "Source code"
---
# Inventory
- `ActionButtons`
- `AjaxContainer`
- `Alert`
- `Button`
- `CheckBox`
- `MarkDown`
- `ModalDesc`
- `Pagination`
- `RecordCount`
- `SimpleRichText`
- `TableFilter`

## `ActionButtons` and shared user/player links
Action button URLs and `Status::hyperlink()` use `uuid` for `User` and `Player` models and retain `id` for other models. Player controllers accept numeric IDs as a fallback for legacy links. This keeps user-facing URLs UUID-based without changing numeric internal AJAX routes.

## `MarkDown` Widget (`common/widgets/MarkDown.php`)
Provides server-side Markdown parsing with custom RPG syntax extensions:
* **Scroll Block (`§§`):** Lines starting with `§§` toggle a `<div class="scroll">` container block.
* **Scroll Text (`++`):** Lines starting with `++` are wrapped in `<p class="text-scroll">`.
* **Dwarvish Text (`--`):** Lines starting with `--` are wrapped in `<p class="text-dwarvish">`.
* **Placeholder Replacement:** Intercepts arbitrary non-standard widget configuration properties and replaces `{placeholder}` tokens in text with HTML-escaped values.
* **XSS Prevention:** Calls `htmlspecialchars` prior to parsing markdown tags.

## `SimpleRichText` Widget (`common/widgets/SimpleRichText.php`)
Provides the toolbar and HTML layout for the custom WYSIWYG editor, binding with `SimpleRichTextEditor` (`common/web/js/simple-rich-text.js`). Includes responsive `flex-wrap` layout for toolbar buttons.

## `TableFilter` Widget (`common/widgets/TableFilter.php`)
Renders the filter controls displayed above an AJAX-loaded table (`common/widgets/views/table-filter.php`):
* **`filterArray` (`array<int|string, string>`):** Values to filter on, where the array key is the value applied as a filter and the value is the label displayed in the UI (e.g. `AppStatus::getUserStatus()`). A simple list of values (consecutive integer keys starting at 0) is supported as a shortcut and uses each value as both the filter and its label, since such keys are structurally identical to a plain list in PHP — callers relying on 0-indexed value => label keys must offset them (this is asserted by `testConsecutiveIntegerKeysAreTreatedAsValueList`). Rendered as inline checkboxes/radios when 3 values or less, as a combo box when more than 3. Nothing is displayed when omitted or empty; `null` is accepted and treated as omitted.
* **Clearing the filter:** single-selection controls (`multipleValues => false`) include an empty "All" choice so a selection can be removed; the AJAX table loader (`TableFilterManager`, see `common/web/js/table-filter.js`) reads both checked `input` controls and selected `option` elements named after `filterName`.
* **`multipleValues`:** Whether several values can be filtered at the same time (default `true`, no action when `filterArray` is omitted).
* **`searchString`:** Whether the free-text search form is added (default `false`).
* **`filterName` / `searchId` / `searchPlaceholder` / `onLoad`:** Optional customization of the input names, search input, and the JS call executed when the filter changes. The default `onLoad` calls the generic `TableFilterManager.loadGenericAjaxTable` loader (`common/web/js/table-filter.js`) passing the configured `filterName` and `searchId` (remembered across pagination and limit changes), so renamed controls keep working with the default loader; pass a custom `onLoad` string for fully custom behavior. Specific tables alias it: `AccessRightManager` (`backend/web/js/access-right.js`) extends `TableFilterManager` with its own toast title.

Rendering of `++`, `--` and `§§`: [typography](/design-system/typography.md) and [scroll block](/design-system/rpg-elements/scroll-block.md).
