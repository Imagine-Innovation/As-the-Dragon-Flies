---
type: Convention
title: "SQL security by design"
description: "Never concatenate user input into SQL; always use PDO prepared statements or the Yii Query Builder."
tags: [conventions, php, sql-security]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: human:CHANGEME, at: YYYY-MM-DDTHH:MM:SSZ }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Policy
Never concatenate user input or dynamic variables into SQL queries. Always use PDO prepared statements or Yii Query Builder.

# Exceptions
- Structural SQL components (such as table names, column names, or fixed SQL keywords) that cannot be parameterized by PDO. In such cases, identifiers must be strictly validated against an explicit whitelist or escaped via Yii's schema identifier quoting methods (e.g., `quoteColumnName`).

See also [security and RBAC](/conventions/security-rbac.md).
