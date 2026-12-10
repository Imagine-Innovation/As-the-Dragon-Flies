---
type: Design Guideline
title: "Grid systems"
description: "Custom column widths for xl, xxl and 3xl screens and a responsive vertical auto-flow grid."
tags: [design, layout, grid, responsive]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Wide desktop column system (grid extensions)
| Breakpoint | Column widths |
|---|---|
| Desktop (`xl`) | Narrow columns 16.66%, three-column clusters 33.33%, mid-size blocks 41.66% and 58.33%, wide sections 66.66% |
| Wide desktop (`xxl`) | Quarter 25%, third 33.33%, half 50%, three-quarter 75% |
| Ultra-wide HD (`3xl`, beyond 1980px) | Standard 12-column grid extended: from single-width segments (8.33%) to full width (100%), with specialized flex-basis sizing |

**Row grid split variations:** structured multi-column splits across `xl`, `xxl` and `3xl` screens, supporting complex card dashboards.

# Responsive vertical auto-flow grid
| Breakpoint | Columns | Repeating rows |
|---|---|---|
| Base | 1 (vertically aligned, CSS grid auto-flowing content sequentially) | up to 18 |
| `lg` | 2 | 9 |
| `xxl` | 3 | 6 |

Thresholds: [breakpoints](/design-system/tokens/breakpoints.md).
