<?php

declare(strict_types=1);

namespace common\helpers;

use Yii;

/**
 * Static replacement for the "level" database table: the 20 levels of the
 * D&D 5e progression with their XP ranges and proficiency bonuses.
 *
 * @phpstan-type LevelEntry array{name: string, xpMin: int, xpMax: int, proficiencyBonus: int}
 */
final class LevelTable
{
    public const MAX_LEVEL = 20;

    /** @var array<int, LevelEntry> */
    private const LEVELS = [
        1 => ['name' => 'First level', 'xpMin' => 0, 'xpMax' => 300, 'proficiencyBonus' => 2],
        2 => ['name' => 'Second level', 'xpMin' => 300, 'xpMax' => 900, 'proficiencyBonus' => 2],
        3 => ['name' => 'Third level', 'xpMin' => 900, 'xpMax' => 2700, 'proficiencyBonus' => 2],
        4 => ['name' => '4th level', 'xpMin' => 2700, 'xpMax' => 6500, 'proficiencyBonus' => 2],
        5 => ['name' => '5th level', 'xpMin' => 6500, 'xpMax' => 14000, 'proficiencyBonus' => 3],
        6 => ['name' => '6th level', 'xpMin' => 14000, 'xpMax' => 23000, 'proficiencyBonus' => 3],
        7 => ['name' => '7th level', 'xpMin' => 23000, 'xpMax' => 34000, 'proficiencyBonus' => 3],
        8 => ['name' => '8th level', 'xpMin' => 34000, 'xpMax' => 48000, 'proficiencyBonus' => 3],
        9 => ['name' => '9th level', 'xpMin' => 48000, 'xpMax' => 64000, 'proficiencyBonus' => 4],
        10 => ['name' => '10th level', 'xpMin' => 64000, 'xpMax' => 85000, 'proficiencyBonus' => 4],
        11 => ['name' => '11th level', 'xpMin' => 85000, 'xpMax' => 100000, 'proficiencyBonus' => 4],
        12 => ['name' => '12th level', 'xpMin' => 100000, 'xpMax' => 120000, 'proficiencyBonus' => 4],
        13 => ['name' => '13th level', 'xpMin' => 120000, 'xpMax' => 140000, 'proficiencyBonus' => 5],
        14 => ['name' => '14th level', 'xpMin' => 140000, 'xpMax' => 165000, 'proficiencyBonus' => 5],
        15 => ['name' => '15th level', 'xpMin' => 165000, 'xpMax' => 195000, 'proficiencyBonus' => 5],
        16 => ['name' => '16th level', 'xpMin' => 195000, 'xpMax' => 225000, 'proficiencyBonus' => 5],
        17 => ['name' => '17th level', 'xpMin' => 225000, 'xpMax' => 265000, 'proficiencyBonus' => 6],
        18 => ['name' => '18th level', 'xpMin' => 265000, 'xpMax' => 305000, 'proficiencyBonus' => 6],
        19 => ['name' => '19th level', 'xpMin' => 305000, 'xpMax' => 355000, 'proficiencyBonus' => 6],
        20 => ['name' => '20th level', 'xpMin' => 355000, 'xpMax' => 999999999, 'proficiencyBonus' => 6],
    ];

    /**
     * Returns the level id such that xpMin <= xp < xpMax. Values outside the
     * table are clamped: XP below the first threshold gives level 1, XP
     * beyond the last threshold gives the highest level.
     *
     * @param int $xp
     * @return int
     */
    public static function getLevelIdByXp(int $xp): int
    {
        Yii::debug("*** debug *** LevelTable::getLevelIdByXp - xp={$xp}");

        if ($xp < self::LEVELS[1]['xpMin']) {
            return 1;
        }

        foreach (self::LEVELS as $levelId => $level) {
            if ($xp >= $level['xpMin'] && $xp < $level['xpMax']) {
                return $levelId;
            }
        }

        return self::MAX_LEVEL;
    }

    /**
     *
     * @param int $levelId
     * @return LevelEntry|null
     */
    public static function getLevel(int $levelId): ?array
    {
        return self::LEVELS[$levelId] ?? null;
    }

    /**
     *
     * @param int $levelId
     * @return string
     */
    public static function getLevelName(int $levelId): string
    {
        return self::LEVELS[$levelId]['name'] ?? '';
    }

    /**
     *
     * @param int $levelId
     * @return int
     */
    public static function getProficiencyBonus(int $levelId): int
    {
        return self::LEVELS[$levelId]['proficiencyBonus'] ?? 0;
    }

    /**
     *
     * @return array<int, LevelEntry>
     */
    public static function getLevels(): array
    {
        return self::LEVELS;
    }

    /**
     *
     * @return array<int, int>
     */
    public static function getLevelIds(): array
    {
        return array_keys(self::LEVELS);
    }
}
