---
type: Design Guideline
title: "Typography and text styles"
description: "Decorated typography with the Berenika font and RPG custom scripts (Dwarvish in Glagolitsa, Scroll in Bastarda)."
tags: [design, typography, rpg]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Decorated typography
| Style | Rule |
|---|---|
| First-letter illumination | Selected paragraphs feature a prominent capital initial in the medieval-inspired **Berenika** sans-serif family, at double standard height (`2em`) |
| Decorated headers | Design sections use the **Berenika** family for thematic textual displays |
| Standard un-decorating | Global overrides strictly omit default link decorations and underlines on specified items |

# RPG custom scripts
| Script | When to use | Styling |
|---|---|---|
| Dwarvish script | Narrative blocks depicting underground races, runic texts, ancient stone carvings | Blocky **Glagolitsa** sans-serif family with a specialized oblique tilt |
| Scroll script | Hand-written messages, magical notes, old parchment transcriptions | Ornate gothic **Bastarda** serif family, `size-adjust` ratio `0.8` to preserve clarity |

Base metrics: [base typography](/design-system/tokens/base-typography.md). The parchment container is the [scroll block](/design-system/rpg-elements/scroll-block.md).

# Markup in story content
| Markup (line prefix) | CSS class | Rendered by |
|---|---|---|
| `§§` | `.scroll` block (toggles open/close) | `MarkDown` widget, `SimpleRichTextEditor` |
| `++` | `.text-scroll` (Scroll script) | idem |
| `--` | `.text-dwarvish` (Dwarvish script) | idem |

See [common widgets](/architecture/common-widgets.md).
