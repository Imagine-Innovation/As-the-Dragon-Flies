---
type: UI Component
title: "Rich text editor (SimpleRichText widget)"
description: "Styling of the home-made SimpleRichText widget: light-yellow warning border and soft blue glow on focus, clean heading spacing in edit screens."
tags: [design, rpg, rich-text-editor]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: css
    resource: ../../../common/web/css/dragon-lite.css
    title: "Core stylesheet the design system is derived from"
---

# Implementation
Home-made Yii2 widget `common\widgets\SimpleRichText` ([source](../../../common/widgets/SimpleRichText.php)); no third-party editor library.

# Styling
- **Focus:** Light Yellow (warning) border overlay supported by soft blue glows.
- Ensures clean spacing of headings inside active edit screens.
