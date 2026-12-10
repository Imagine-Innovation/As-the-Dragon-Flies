---
type: Convention
title: "Strict typing"
description: "Every PHP file declares strict_types=1 and types arguments, properties and return values exhaustively."
tags: [conventions, php, strict-typing]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Policy
Place `declare(strict_types=1);` at the top of every PHP file to prevent implicit type coercion. Type function arguments, class properties, and return values exhaustively.

# Exceptions
- View templates (`backend/views/*`, `frontend/views/*`) and simple HTML layout snippets where strict scalar types can interfere with framework rendering helpers or HTML generation.
- Legacy code refactorings where adding `declare(strict_types=1)` would break third-party/framework type coercion without clear benefit, or where explicit review instructions dictate otherwise.
