---
type: Design Token Set
title: "Color palette"
description: "RGBA color tokens grouped by functional block, supporting translucency and overlay effects."
tags: [design, tokens, colors]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

The design system employs a rich color model defined in RGBA values to support translucency and overlay effects. `↳` marks a variant of the token above it.

# Cool spectrum (blue to green)
| Token | Value | Usage |
|---|---|---|
| Blue | `rgba(0,123,255,1)` | A primary active blue color |
| ↳ Blue 25% | `rgba(0,123,255,0.25)` | Semi-translucent blue for focus states and light highlights |
| ↳ Blue 50% | `rgba(0,123,255,0.5)` | Mid-translucent blue for disabled checked states |
| Light Blue | `rgba(170,221,238,1)` | Soft, high-brightness blue, used primarily for active range indicators |
| Cyan | `rgba(23,162,184,1)` | High-visibility informative cyan |
| ↳ Cyan 50% | `rgba(23,162,184,0.5)` | Semi-translucent informative cyan for badge shadows and glows |
| Teal | `rgba(32,201,151,1)` | A secondary accent green-blue color |
| Green | `rgba(40,167,69,1)` | Semantic success green |
| ↳ Green 50% | `rgba(40,167,69,0.5)` | Semi-translucent success green for highlights and secondary triggers |
| ↳ Green 25% | `rgba(40,167,69,0.25)` | Soft translucent success green background helper |
| Light Green | `rgba(204,238,204,1)` | Soft pastel green background helper for success callouts |

# Warm spectrum (red to yellow)
| Token | Value | Usage |
|---|---|---|
| Red | `rgba(220,53,69,1)` | Semantic danger and aggressive alert red |
| ↳ Red 25% | `rgba(220,53,69,0.25)` | Translucent red background highlight |
| ↳ Red 50% | `rgba(220,53,69,0.5)` | Translucent red shadow/glow indicator |
| Orange | `rgba(253,126,20,1)` | Energetic secondary highlight and active anchor color |
| Yellow | `rgba(255,193,7,1)` | Radiant primary accent yellow, used extensively for primary links, text highlights, and borders |
| ↳ Yellow 50% | `rgba(255,193,7,0.5)` | Translucent yellow shadow/glow indicator |
| Light Yellow | `rgba(255,238,187,1)` | Soft pastel yellow for background warnings, markers, and input focus outlines |

# Purple tones
| Token | Value | Usage |
|---|---|---|
| Indigo | `rgba(102,16,242,1)` | Deep accent purple-blue |
| Purple | `rgba(111,66,193,1)` | Vibrant thematic purple |

# Grayscale and alpha scales
Dark scales are translucent dark backgrounds; light scales are translucent white overlays; the gray step scale goes from Gray 1 (deepest) to Gray E (lightest).

| Token | Value | Usage |
|---|---|---|
| Black | `rgba(0,0,0,1)` | Deep black base |
| ↳ Dark 95% | `rgba(0,0,0,0.95)` | Near-opaque dark background for dropdowns and overlay elements |
| ↳ Dark 75% | `rgba(0,0,0,0.75)` | High-contrast translucent dark overlay for button templates |
| ↳ Dark 50% | `rgba(0,0,0,0.5)` | Moderate-contrast background overlay |
| ↳ Dark 25% | `rgba(0,0,0,0.25)` | Low-contrast translucent block background used for tables and cards |
| ↳ Dark 10% | `rgba(0,0,0,0.1)` | Thin translucent shading for headers, footers, and inner toolbars |
| ↳ Dark 00% | `rgba(0,0,0,0)` | Fully transparent placeholder |
| Dark Gray | `rgba(56,51,51,1)` | Base background dark slate color |
| Dark Gray 50% | `rgba(56,51,51,0.5)` | Mid-translucent base background |
| Gray | `rgba(108,117,125,1)` | Standard structural gray |
| ↳ Gray 50% | `rgba(108,117,125,0.5)` | Mid-translucent structural gray |
| ↳ Gray 1 | `rgba(17,17,17,1)` | Extremely deep gray |
| ↳ Gray 2 | `rgba(34,34,34,1)` | Deep gray for high contrast text elements |
| ↳ Gray 4 | `rgba(68,68,68,1)` | Medium-deep gray |
| ↳ Gray 6 | `rgba(102,102,102,1)` | Medium gray |
| ↳ Gray 8 | `rgba(136,136,136,1)` | Medium-light gray |
| ↳ Gray A | `rgba(170,170,170,1)` | Soft structural gray |
| ↳ Gray C | `rgba(204,204,204,1)` | Soft border gray |
| ↳ Gray E | `rgba(238,238,238,1)` | Very soft light-gray boundary lines |
| ↳ Light 05% | `rgba(255,255,255,0.05)` | Faint layout highlight overlay |
| ↳ Light 10% | `rgba(255,255,255,0.1)` | Subtle visual layout highlight/hover overlay |
| ↳ Light 25% | `rgba(255,255,255,0.25)` | Low-opacity visual separation lines and checkboxes |
| ↳ Light 50% | `rgba(255,255,255,0.5)` | Moderate-opacity soft border lines, labels, and disabled states |
| ↳ Light 75% | `rgba(255,255,255,0.75)` | Highly visible soft light text color |
| ↳ Light 85% | `rgba(255,255,255,0.85)` | Primary soft-white body text color |
| Light Gray | `rgba(248,249,250,1)` | Standard soft off-white background |
| ↳ Light Gray 50% | `rgba(248,249,250,0.5)` | Soft off-white translucent state trigger |
| White | `rgba(255,255,255,1)` | Pure canvas white |

See the [Bootstrap mapping](/design-system/tokens/bootstrap-mapping.md).
