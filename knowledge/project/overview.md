---
type: Project
title: "Project overview — As the Dragon Flies"
description: "Web platform for D&D-style turn-based RPG adventures: players build characters and play quests in real time; designers author stories; admins manage users and access."
tags: [project, overview]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
resource: https://github.com/Imagine-Innovation/As-the-Dragon-Flies
---
# Purpose
As the Dragon Flies is a comprehensive web-based platform designed to facilitate rich role-playing game (RPG) experiences, likely inspired by classic tabletop games like Dungeons & Dragons. Built on the robust Yii 2 Advanced Project Template, it provides a structured environment for players, game masters, and designers.

# Roles
| Role | Flag | Application | Main features |
|---|---|---|---|
| Player | `is_player` | frontend | Sign up, character builder, tavern, quests on the [VTT](/architecture/frontend-vtt.md), chat, inventory and shop |
| Designer / Game Master | `is_designer` | backend | Stories, chapters, missions, actions and outcomes; races, classes, items, spells |
| Administrator | `is_admin` | backend | Users, [access rights](/architecture/access-control.md), KPI dashboard, [database monitoring](/architecture/backend-db-monitor.md) |

## For Players

1.  **Getting Started:**
    *   **Account Creation:** New players can sign up for an account through the registration page (`site/signup`). Email verification (`site/verify-email`, `site/resend-verification-email`) may be required.
    *   **Login:** Registered players can log in using their credentials (`site/login`).

2.  **Character Creation:**
    *   The platform likely provides a character builder tool (suggested by `PlayerBuilderController`).
    *   Players can define their character's name, choose a race (`Race` model), class (`CharacterClass` model), and alignment (`Alignment` model).
    *   Allocate ability scores, select skills, traits, and potentially initial equipment (`Equipment` model).
    *   (Potentially) Choose an avatar for their character (inferred from `ImageUploadForm`).

3.  **Joining Adventures:**
    *   **The Tavern/Quest Hub:** Quests (`Quest` model) might be found and joined via a central interface, possibly referred to as a "Tavern" or quest listing area.
    *   Players can view available stories (`Story` model) and quests suitable for their character.

4.  **Playing the Game:**
    *   **Interactive Gameplay:** Participate in quests with real-time updates and interactions, delivered through HTTP long polling (`NotificationClient`, `quest/ajax-wait-events`).
    *   **Chat:** Communicate with the Game Master and other players through an integrated chat system (`QuestChat`).
    *   **Inventory Management:** Manage your character's items (`Item` model) and equipment acquired during adventures.
    *   **Character Progression:** Characters likely gain experience and levels, though specific mechanics are not detailed.

## For Designers / Game Masters (GMs)

Designers and GMs (users with `is_designer` flag) are the storytellers and world-builders. The backend interface provides tools for:

*   **Story and Quest Creation:** Design intricate narratives (using `Story` and `Quest` models), define quest objectives, encounters (`QuestEncounter`), and rewards.
*   **Content Management:**
    *   Create and manage character classes (`CharacterClassController`), races (`RaceController`), and alignments (`AlignmentController`).
    *   Define items (`ItemController`), equipment, and magical spells (`SpellController`) available in the game world.
    *   Develop rules and game mechanics (`RuleController`).
*   **(Potentially) Live Game Management:** GMs might have tools to oversee active quests (`QuestPlayer` model indicates player involvement in quests), guide players, or manage non-player characters (NPCs).

## For Administrators

Administrators (users with `is_admin` flag) have oversight of the platform:

*   **User Management:** View user accounts (`UserController`), manage user roles (player, designer, admin via `is_player`, `is_designer`, `is_admin` flags in `User` model), and monitor user activity logs (`UserLog`).
*   **Access Rights Configuration:** Define permissions for different parts of the application based on user roles and context using the `AccessRight` system (`AccessRightController`, `ManageAccessRights` component).
*   **System Maintenance & Configuration:** (Details would depend on specific backend modules not fully explored, but general site settings might be available).

This guide provides a general overview. Specific functionalities may vary as the platform evolves.
# Out of scope
- [TO COMPLETE]

See the [architecture overview](/architecture/overview.md) and the [domain model](/domain/model-overview.md).
