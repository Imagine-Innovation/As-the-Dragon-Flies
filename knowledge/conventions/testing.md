---
type: Convention
title: "Testing requirements"
description: "New components, helpers and services ship with happy-path, boundary-value and resilience tests."
tags: [conventions, tests, codeception]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Happy path and boundary value testing
**Policy:** Every newly created component, helper, or service must include unit/integration tests covering:
- Standard execution paths (Happy path)
- Boundary values (`null`, `0`, empty string `''`, maximum limits like 100%, page index bounds)

**Exceptions:** Pure view templates, static layout views, or simple configuration files containing no executable business logic.

# Resilience and edge-case testing
**Policy:** Write tests verifying graceful handling of negative conditions:
- Missing parameters
- Out-of-bound inputs (e.g., 150%)
- Incorrect data types (e.g., passing string `'hello'`, array `[12]`, or `null` where an integer or array is expected)
- Potential runtime crashes (e.g., division by zero)
- Non-existent array key lookups (e.g., `$array['non_existent_key']`)

**Exceptions:** Private internal helper methods where strict type declarations at the caller level make bad inputs impossible at compile/runtime.

# Test suites
| Application | Suites |
|---|---|
| common | unit |
| frontend | unit, functional, acceptance |
| backend | unit, functional |

Backend suites must use the `backend\tests` namespace.

# Existing tests (33)
- `backend/tests/functional/LoginCest.php`
- `backend/tests/functional/OutcomeCest.php`
- `common/tests/unit/components/AjaxRequestTest.php`
- `common/tests/unit/components/AppStatusTest.php`
- `common/tests/unit/components/DialogLogTest.php`
- `common/tests/unit/components/EventWaiterTest.php`
- `common/tests/unit/components/QuestManagerTest.php`
- `common/tests/unit/helpers/DateTimeHelperTest.php`
- `common/tests/unit/helpers/JsonHelperTest.php`
- `common/tests/unit/helpers/LevelHelperTest.php`
- `common/tests/unit/models/ItemTest.php`
- `common/tests/unit/models/LoginFormTest.php`
- `common/tests/unit/models/PlayerTest.php`
- `common/tests/unit/models/QuestLogTest.php`
- `common/tests/unit/models/events/EventMessageTest.php`
- `common/tests/unit/widgets/MarkDownTest.php`
- `common/tests/unit/widgets/TableFilterTest.php`
- `frontend/tests/acceptance/HomeCest.php`
- `frontend/tests/functional/AboutCest.php`
- `frontend/tests/functional/ContactCest.php`
- `frontend/tests/functional/HomeCest.php`
- `frontend/tests/functional/LoginCest.php`
- `frontend/tests/functional/ResendVerificationEmailCest.php`
- `frontend/tests/functional/SignupCest.php`
- `frontend/tests/functional/VerifyEmailCest.php`
- `frontend/tests/unit/controllers/GameControllerTest.php`
- `frontend/tests/unit/helpers/PayloadHelperTest.php`
- `frontend/tests/unit/models/ContactFormTest.php`
- `frontend/tests/unit/models/PasswordResetRequestFormTest.php`
- `frontend/tests/unit/models/ResendVerificationEmailFormTest.php`
- `frontend/tests/unit/models/ResetPasswordFormTest.php`
- `frontend/tests/unit/models/SignupFormTest.php`
- `frontend/tests/unit/models/VerifyEmailFormTest.php`

# Rule
Don't delete tests to make a build pass. Fix the code or flag the test as broken (see [guardrails](/conventions/guardrails.md)).

# Commands
See the [test runbook](/runbooks/run-tests.md).
