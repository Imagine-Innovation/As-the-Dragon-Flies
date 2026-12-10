---
type: Design Guideline
title: "VTT layout grid"
description: "Mobile-first CSS grid of the game screen (vtt.css), from one column under 768px to a four-panel layout at 1981px and above."
tags: [design, layout, vtt, responsive]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../frontend/web/css/vtt.css
    title: "Source code"
---
Mobile-first CSS grid layout designed specifically for gameplay:
* **Mobile (< 768px):** Single column grid (`stage`, `sidebar`), offcanvas character drawer.
* **Tablet Portrait (768px – 991px):** Stacked grid (`party`, `stage`, `sidebar`).
* **Tablet Landscape (992px – 1199px):** Two-column layout (`280px minmax(0, 1fr)`).
* **Desktop (1200px – 1599px):** Three independent columns (`260px minmax(0, 1fr) 320px`) with sticky party and sidebar panels.
* **Full HD (1600px – 1980px):** Scaled desktop grid up to 1880px max-width.
* **Ultra-wide (≥ 1981px):** Expanded four-panel layout (`340px minmax(0, 1180px) 620px`) displaying journal and chat feeds side-by-side.

Breakpoints: [tokens](/design-system/tokens/breakpoints.md).
