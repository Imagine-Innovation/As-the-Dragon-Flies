---
type: Design Guideline
title: "Layout and page structure"
description: "Containers, fixed 72px page header, site logo, content title sections, action toolbars and footer."
tags: [design, layout]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Containers
| Container | Rule |
|---|---|
| Standard | Stretches to a maximum of `95%` of the screen width, with standard horizontal cushions |
| Fluid | Full screen width, with consistent horizontal cushions |

# Page header and core structure
- **Global page header:** fixed at the top of the viewport; `72px` high; Dark 25% background with a deep dark shadow boundary; standard right-hand cushions; smooth background color and shadow transitions.
- **Tavern/site logo:** inside the header, vertically aligned in a flexbox layout; standardized left-hand cushion; high-contrast white text at `1.3rem`, normal font weight.
- **Main layout shell:** relative positioning reference that contains the dynamic view elements.

# Content title sections
Flexible rows aligning title headings with optional action buttons. Headers are uppercase, `1.15rem`, line height `140%`. Subheadings are `1rem` in a muted light gray.

# Action toolbars
Fixed height of `4.5rem`, housing functional buttons.

| Variant | Background |
|---|---|
| Inner toolbar | Dark 10% |
| Outer toolbar | Dark 25%, with bottom shadow boundaries |

# Footer
Centered layout with ample vertical cushions; simple bullet-separated links in soft light gray.

Tokens: [colors](/design-system/tokens/colors.md). Grids: [grid](/design-system/grid.md).
