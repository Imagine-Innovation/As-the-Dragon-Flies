---
type: UI Component
title: "Character avatars and thumbnails"
description: "80px circular yellow-bordered avatars magnified x3 on hover; 50px thumbnails magnified x5."
tags: [design, rpg, avatars]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

| Element | Size | Style | Hover |
|---|---|---|---|
| Circular avatar | `80px` × `80px` | Circle frame, prominent Yellow border, `object-fit` crop | Rapid scale transition to `scale(3)`, high z-index to overlay adjacent cards |
| Thumbnail (list views) | `50px` × `50px` | Standard | Scale transition to `scale(5)` |
