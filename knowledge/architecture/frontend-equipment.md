---
type: Architecture Note
title: "Equipment paperdoll"
description: "EquipmentHandler maps clickable SVG body zones to PlayerItemController equip and disarm endpoints, refreshing three SVG targets."
tags: [architecture, frontend, equipment]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
sources:
  - id: code1
    resource: ../../frontend/web/js/equipment-manager.js
    title: "Source code"
  - id: code2
    resource: ../../frontend/controllers/PlayerItemController.php
    title: "Source code"
---
Equipment paperdoll functionality is encapsulated by `EquipmentHandler` (`frontend/web/js/equipment-manager.js`).

```
 +-----------------------------------------------------------------------+
 |                         EquipmentHandler                              |
 |                                                                       |
 |   SVG Body Zones:                                                     |
 |   [equipmentHeadZone]      -> Filter 'Helmet' -> Disarm / Equip       |
 |   [equipmentChestZone]     -> Filter 'Armor'  -> Disarm / Equip       |
 |   [equipmentRightHandZone] -> Filter 'Weapon', 'Tool' -> Disarm/Equip |
 |   [equipmentLeftHandZone]  -> Filter 'Weapon', 'Shield' -> Disarm/Equip|
 +-----------------------------------------------------------------------+
                                     |
                                     v
 +-----------------------------------------------------------------------+
 |                     PlayerItemController.php                          |
 |                                                                       |
 |   - actionAjaxEquipment($playerId): Returns inventory HTML & items    |
 |   - actionAjaxEquipPlayer(): Equips item & recalculates Armor Class  |
 |   - actionAjaxDisarmPlayer(): Disarms body zone                       |
 +-----------------------------------------------------------------------+
                                     |
                                     v
 +-----------------------------------------------------------------------+
 |                   SVG Rendering Update Targets                        |
 |   - #svg-modal (Modal View)                                           |
 |   - #svg-aside (Desktop Side Panel)                                   |
 |   - #svg-aside-offcanvas (Mobile Offcanvas Drawer)                   |
 +-----------------------------------------------------------------------+
```

Equipped slots are columns of [player](/domain/tables/player.md) (decision [ADR-0004](/decisions/0004-merge-player-body-into-player.md)); armor class is recomputed by `PlayerManager::updateArmorClass()`.
