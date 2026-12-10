---
type: UI Component
title: "RPG image cards"
description: "Square image cards with a black-to-transparent gradient overlay for white titles, and hover depth effects."
tags: [design, rpg, image-cards]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

- Square-aspect container with a custom overlay transition.
- Linear gradient overlay at the base, from solid black at `0%` to transparent at `100%`, guaranteeing readable white title overlays over multi-colored images.
- Hover: subtle card translation and bottom shadow to provide depth.
