---
type: UI Component
title: "Forms and input fields"
description: "Square input controls with Light 25% borders, required-field asterisk, Select2 styling, custom checkboxes, radios and range sliders."
tags: [design, components, forms, select2]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Standard input controls
| State / element | Rule |
|---|---|
| Field | Border radius `0`; thin Light 25% border; custom height; subtle focus shadow glow; placeholder in Light 50% |
| Disabled | Transparent background, standard visibility |
| Focused | Border shifts to Light 50%, soft glowing focus shadow |
| Required indicator | Colored asterisk appended to the label, in the semantic Danger color |

# Select2 integration
- **Multi-select:** transparent background, soft light-gray choices, subtle border color transitions.
- **Single-select:** transparent background with a custom SVG caret as positioned background image.
- **Dropdown options:** Dark 95% translucent overlays with subtle fade-in animations.

# Custom checkboxes and radio buttons
- Absolute positioning layers hide the default inputs under custom overlays.
- **Checked checkbox:** custom SVG checkmark overlay.
- **Checked radio:** custom SVG white circle center icon over a rounded boundary outline.

# Custom range sliders
- Full container width; cross-browser styling (WebKit, Mozilla, Microsoft Edge).
- Highly visible tracks; circular responsive thumbs in semantic Blue that shift to Light Blue when pressed.

Toggle switches: see [toggle switches](/design-system/rpg-elements/toggle-switch.md).
