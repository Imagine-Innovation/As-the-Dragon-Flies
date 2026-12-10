---
type: Design Guideline
title: "Stylesheets"
description: "Where styles live: dragon-lite.css (15 sections), fonts, icons, the VTT grid and the backend site.css."
tags: [design, css]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../common/web/css/
    title: "Source code"
  - id: code2
    resource: ../../frontend/web/css/vtt.css
    title: "Source code"
  - id: code3
    resource: ../../backend/web/css/site.css
    title: "Source code"
---
# Files
| File | Role |
|---|---|
| `common/web/css/dragon-lite.css` | Main theme, source of this design system |
| `common/web/css/fonts.css` | `@font-face` declarations (Berenika, Glagolitsa, Bastarda…) |
| `common/web/css/icons.css`, `dev-icons.css`, `dev-fonts.css` | Icon sets and developer previews |
| `frontend/web/css/vtt.css` | [VTT layout](/design-system/vtt-layout.md) |
| `backend/web/css/site.css` | Admin layout utilities (`.flex-grow-min-0`) |

# Sections of `dragon-lite.css`
Main stylesheet enforcing the dark fantasy RPG aesthetic. Structured into 15 logical sections that implement the [design system](/design-system/index.md):
1. `ROOT`: CSS variables (colors `--yellow`, `--dark-25`, `--light-10`, typography `--font-body`, `--font-heading`).
2. `TYPOGRAPHY`: Headings (`Berenika` serif font), paragraphs, lists.
3. `BASE`: Body background, general layout defaults.
4. `TABLES`: Custom dark data tables (`.table-dragon`).
5. `FORMS`: Inputs, toggle switches (`.toggle-switch`), labels.
6. `CARDS`: Container cards (`.card`).
7. `NAV_COMPONENTS`: Navbars, pills, tabs.
8. `BREADCRUMB_PAGINATION_BADGES`: Custom badges and paginators.
9. `MODALS`: Modal dialogs (`.modal-content`).
10. `LIST_VIEWS`: Custom list items.
11. `LAYOUT`: Flexible layout containers.
12. `UTILITIES`: Spacing, text helper classes (`.text-scroll`, `.text-dwarvish`, `.flex-grow-min-0`).
13. `ANIMATIONS`: Blinking status indicators (`.blink`).
14. `APP_SPECIFIC`: RPG specific widgets.
15. `PRINT`: Print style overrides.

When adding styles, put them in the matching section and reuse the [tokens](/design-system/tokens/).
