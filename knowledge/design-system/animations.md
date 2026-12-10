---
type: Design Guideline
title: "Animations"
description: "Lightweight keyframe animations: blink, color cycling, SVG dash path and rotation."
tags: [design, animations]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

The design system uses lightweight, optimized keyframe animations to guide player interaction.

| Animation | Behavior | Use |
|---|---|---|
| Blink | Toggles opacity between `1` and `0` | Used by `.blink` (`1s step-end infinite`): active cursors, target alerts, immediate threats |
| Color cycling | Cycles SVG stroke outlines through Red, Blue, Green, Yellow | **Defined but unused** (no CSS rule references it) |
| Dash path (SVG progress) | Animates SVG path lines from fully masked to fully visible | Used by `.path` (`animation: dash 2s linear forwards`) |
| Rotation | Continuous clockwise rotation | **Defined but unused**; spinners use Bootstrap `.spinner-border` (e.g. `AjaxContainer`) |

Print: animations' glows are removed, see [print](/design-system/print.md).

> **Note:** keyframes are named `blink`, `color`, `dash` and `rotate` in `dragon-lite.css`; `color` and `rotate` are not used anywhere in the code and are candidates for removal.
