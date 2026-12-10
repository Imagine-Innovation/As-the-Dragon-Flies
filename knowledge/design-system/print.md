---
type: Design Guideline
title: "Print media overrides"
description: "Print overrides for character sheets, campaign summaries and spell lists: no shadows, black on white, hidden controls, no page splits."
tags: [design, print]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

Players print character sheets, campaign summaries and spell lists; the design system applies these overrides for paper media:

| Override | Rule |
|---|---|
| Drop shadow erasure | Remove all text shadows, box shadows and glow animations to save toner |
| Contrast conversion | White backgrounds, deep black typography |
| Structural outlines | Decorative colors replaced by thin black border rules |
| Element hiding | Hide header navigation bars, player controls, action menus and interactive buttons |
| Page breaks | Never split image cards, tables or lists across pages |
