---
type: Convention
title: "Frontend code rules"
description: "Rules for frontend changes: DOM guards, VTT context preservation, output escaping, structured AJAX errors, no edits to vendor assets."
tags: [conventions, frontend]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../frontend/
    title: "Source code"
---
When modifying or expanding the frontend codebase, adhere strictly to the following guidelines:

1. **DOM Access Safety:** Always verify DOM element existence via `DOMUtils.exists('#elementId')` or explicit null guards before attaching events or setting HTML to avoid JavaScript runtime errors.
2. **Context Preservation:** When updating VTT state or actions, ensure hidden input tags (`#hiddenQuestProgressId`, `#hiddenQuestMissionId`, etc.) are updated via `vtt.updateContext()` so subsequent AJAX requests do not send stale data.
3. **Escaping Output:** Always escape dynamic user inputs, character names, or mission titles in PHP views using `Html::encode()`.
4. **AJAX Error Guards:** Server AJAX actions in controllers must validate request types (`$this->request->isAjax`) and return structured JSON responses (`['error' => true, 'msg' => ...]`) rather than throwing raw unhandled HTTP 400 exceptions.
5. **No Direct Modifying of Minified Vendor Assets:** Vendor files in `web/offline/` or minified libraries shall not be edited directly. Modify source CSS (`dragon-lite.css`, `vtt.css`) or custom JS files.
6. **Testing:** Run frontend Codeception unit and functional test suites (`cd frontend && ../vendor/bin/codecept run`) whenever core controller actions or models are updated.
