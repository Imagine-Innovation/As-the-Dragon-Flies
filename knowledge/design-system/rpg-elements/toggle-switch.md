---
type: UI Component
title: "Toggle switches"
description: "36x20px flexbox toggles with a transparent checkbox over a sliding switch that turns danger red when checked."
tags: [design, rpg, toggle-switch]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

| Aspect | Rule |
|---|---|
| Container | Flexbox, `36px` wide × `20px` high |
| Input | Fully transparent checkbox over a custom sliding switch background |
| Checked | Smooth sliding animation moves the knob horizontally; slider turns semantic Danger red |
| Disabled | Translucent opacity filter indicating a locked state |
