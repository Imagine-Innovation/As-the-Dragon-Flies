---
type: Reference
title: "AppStatus enum"
description: "Integer-backed enum of every status used by users, quests, stories, quest players, missions and action outcomes (bit mask)."
tags: [domain, status, enum]
status: draft
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: c1
    resource: ../../common/components/AppStatus.php
    title: "Source code"
---

`common\components\AppStatus` is an `int`-backed PHP enum. Labels are translated with `Yii::t('app', …)` in `getLabel()`.

| Scope | Case | Value | Note |
|---|---|---|---|
| Global/User/Player statuses | `DELETED` | `0` |  |
| Global/User/Player statuses | `INACTIVE` | `9` |  |
| Global/User/Player statuses | `ACTIVE` | `10` |  |
| Quest statuses | `WAITING` | `100` |  |
| Quest statuses | `PLAYING` | `101` |  |
| Quest statuses | `PAUSED` | `102` |  |
| Quest statuses | `COMPLETED` | `103` |  |
| Quest statuses | `ABORTED` | `109` |  |
| Story statuses | `DRAFT` | `200` |  |
| Story statuses | `PUBLISHED` | `201` |  |
| Story statuses | `ARCHIVED` | `202` |  |
| QuestPlayer status | `ONLINE` | `300` |  |
| QuestPlayer status | `OFFLINE` | `301` |  |
| QuestPlayer status | `LEFT` | `302` |  |
| QuestPlayer status | `DEAD` | `303` |  |
| QuestPlayer status | `OVER` | `304` |  |
| Mission/Progress status | `PENDING` | `400` |  |
| Mission/Progress status | `IN_PROGRESS` | `401` |  |
| Mission/Progress status | `TERMINATED` | `402` |  |
| Mission/Progress status | `SKIPPED` | `403` |  |
| Action status used for bitwise comparison as a status bit mask | `PARTIAL` | `1` | Binary: 001=1 |
| Action status used for bitwise comparison as a status bit mask | `SUCCESS` | `2` | Binary: 010=2 |
| Action status used for bitwise comparison as a status bit mask | `FAILURE` | `4` | Binary: 100=4 |
| Action status used for bitwise comparison as a status bit mask | `NOT_FAILED` | `3` | Binary: 011=3 (2 | 1) |
| Action status used for bitwise comparison as a status bit mask | `NOT_SUCCEEDED` | `5` | Binary: 101=5 (4 | 1) |
| Action status used for bitwise comparison as a status bit mask | `ANY_OUTCOME` | `7` | Binary: 111=7 (4 | 2 | 1) |
| Action status used for bitwise comparison as a status bit mask | `ITEM_MISSING` | `8` |  |

Action outcome values are a **bit mask**: combine `PARTIAL`, `SUCCESS` and `FAILURE` with bitwise operators.

> The values above are extracted from the code, which is authoritative.
