---
type: Design Token Set
title: "Responsive breakpoints"
description: "Viewport width thresholds from xs (0) to 3xl (1981px) and what each handles."
tags: [design, tokens, responsive]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

| Name | Threshold | Purpose |
|---|---|---|
| Extra small (`xs`) | `0` | Base layout |
| Small (`sm`) | `576px` | Mobile landscapes and tight modal centering |
| Medium (`md`) | `768px` | Standard tablet boundary and layout adjustments |
| Large (`lg`) | `992px` | Tablet landscape and dual-column grid conversions |
| Extra large (`xl`) | `1200px` | Standard desktop viewport grid mapping |
| Extra extra large (`xxl`) | `1600px` | Wide-screen alignment rules |
| Extreme high definition (`3xl`) | `>= 1981px` | Ultra-wide HD |

See the [grid](/design-system/grid.md).
