---
type: Convention
title: "Web assets parsing policy"
description: "Agents analyze CSS and JS files under web/ but not multimedia, minified vendor or web/offline assets."
tags: [conventions, agents, assets]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Policy
CSS (`.css`) and JavaScript (`.js`) files in `web/` subdirectories **shall be analyzed and parsed**. Non-code multimedia assets (images, audio files, compiled binary fonts) shall not be analyzed.

# Exceptions
Minified vendor libraries (e.g., `jquery.min.js`, `bootstrap.min.css`) or third-party assets in `web/offline/` unless explicitly requested for debugging.

The main project stylesheet `common/web/css/dragon-lite.css` is in scope; its intent is documented in the [design system](/design-system/index.md).
