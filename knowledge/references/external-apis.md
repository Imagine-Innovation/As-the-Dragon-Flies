---
type: Reference
title: "External integrations"
description: "No third-party API is called by the application code; email goes through Symfony Mailer (file transport in dev)."
tags: [reference, integration]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

| Service | Purpose | Component | Notes |
|---|---|---|---|
| Email (SMTP or provider) | Sign-up verification, password reset | `mailer` (`yii\symfonymailer\Mailer`), views in `common/mail/` | Dev writes emails to files (`useFileTransport`) [TO COMPLETE production transport] |
| Web Speech API (browser) | Text-to-speech fallback for dialogues | `SpeechSynthesisUtterance` in the VTT | No server call |

No HTTP client calls (`curl`, Guzzle) were found in `common/`, `frontend/`, `backend/` or `console/`.
