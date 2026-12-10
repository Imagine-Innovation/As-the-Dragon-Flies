---
type: Design Guideline
title: "Utilities and helpers"
description: "Background, border, structural and alignment utility classes."
tags: [design, utilities]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Background utilities
| Utility | Background |
|---|---|
| Danger | Red |
| Dark | Dark Gray |
| Info | Cyan |
| Primary | Blue |
| Purple | Thematic Purple |
| Secondary | Medium Gray |
| Success | Green |
| Transparent | Background color omitted |
| Warning | Yellow |

# Border utilities
| Utility | Effect |
|---|---|
| Standard border | Soft Gray E outline |
| Border-0 | Strict border erasure |
| Border bottom | Bottom-only Gray E line |
| Border secondary | Medium-gray outline |
| Border warning | Radiant Yellow border highlight |

# Structural and alignment helpers
- **Clearfix:** pseudo-element block erasure to contain floating layout cards.
- **Pill shape:** border-radius multipliers for pill-shaped badges.
- **Visibility helpers:** invisible/visible overrides.
- **Absolute/fixed layouts:** utility overlays for positioning content grids.
