---
type: Convention
title: "Backend code rules"
description: "Rules for backend changes: access rules, grid containers, Pjax download buttons, rich text styling, test namespace."
tags: [conventions, backend]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../backend/
    title: "Source code"
---
When modifying or expanding the backend codebase, adhere strictly to the following guidelines:

1. **Access Control Checks:** Ensure all new controller actions define appropriate access rules matching `AccessRightsManager::isRouteAllowed($action->controller)` within deferred closures.
2. **Layout Container Safeguards:** Ensure top-level containers inside backend views use Bootstrap grid rows with gutter spacing (e.g. `.row.g-3`) and responsive columns (e.g. `col-12 col-md-10`) to maintain layout integrity.
3. **Pjax Download Buttons:** When placing file download links or action buttons inside Pjax-enabled containers, append `'data-pjax' => '0'` to the button attributes to bypass Pjax request interception.
4. **Rich Text Content Styling:** Ensure backend forms using rich text fields rely on `SimpleRichTextEditor` (`common/web/js/simple-rich-text.js`) and include `/common/web/css/fonts.css` and `/common/web/css/dragon-lite.css` so formatting classes (`.text-scroll`, `.text-dwarvish`) render accurately.
5. **Codeception Test Namespace:** Ensure Codeception suite configurations for backend testing (e.g., `backend/tests/unit.suite.yml`) strictly use the `backend\tests` namespace.
6. **Static Analysis & Testing:** Verify changes by running PHPStan (`vendor/bin/phpstan analyse`) and Codeception unit tests (`cd backend && ../vendor/bin/codecept run`) before committing code.
