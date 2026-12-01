<?php

declare(strict_types=1);

namespace common\helpers;

use Yii;
use yii\helpers\Html;

/**
 * Static replacement for the "level" database table: the 20 levels of the
 * D&D 5e progression with their XP ranges and proficiency bonuses.
 *
 * @phpstan-type LevelEntry array{xpMin: int, xpMax: int, proficiencyBonus: int}
 */
final class LevelHelper
{
    public const MAX_LEVEL = 20;

    /** @var array<int, LevelEntry> */
    private const LEVELS = [
        1 => ['xpMin' => 0, 'xpMax' => 300, 'proficiencyBonus' => 2],
        2 => ['xpMin' => 300, 'xpMax' => 900, 'proficiencyBonus' => 2],
        3 => ['xpMin' => 900, 'xpMax' => 2700, 'proficiencyBonus' => 2],
        4 => ['xpMin' => 2700, 'xpMax' => 6500, 'proficiencyBonus' => 2],
        5 => ['xpMin' => 6500, 'xpMax' => 14000, 'proficiencyBonus' => 3],
        6 => ['xpMin' => 14000, 'xpMax' => 23000, 'proficiencyBonus' => 3],
        7 => ['xpMin' => 23000, 'xpMax' => 34000, 'proficiencyBonus' => 3],
        8 => ['xpMin' => 34000, 'xpMax' => 48000, 'proficiencyBonus' => 3],
        9 => ['xpMin' => 48000, 'xpMax' => 64000, 'proficiencyBonus' => 4],
        10 => ['xpMin' => 64000, 'xpMax' => 85000, 'proficiencyBonus' => 4],
        11 => ['xpMin' => 85000, 'xpMax' => 100000, 'proficiencyBonus' => 4],
        12 => ['xpMin' => 100000, 'xpMax' => 120000, 'proficiencyBonus' => 4],
        13 => ['xpMin' => 120000, 'xpMax' => 140000, 'proficiencyBonus' => 5],
        14 => ['xpMin' => 140000, 'xpMax' => 165000, 'proficiencyBonus' => 5],
        15 => ['xpMin' => 165000, 'xpMax' => 195000, 'proficiencyBonus' => 5],
        16 => ['xpMin' => 195000, 'xpMax' => 225000, 'proficiencyBonus' => 5],
        17 => ['xpMin' => 225000, 'xpMax' => 265000, 'proficiencyBonus' => 6],
        18 => ['xpMin' => 265000, 'xpMax' => 305000, 'proficiencyBonus' => 6],
        19 => ['xpMin' => 305000, 'xpMax' => 355000, 'proficiencyBonus' => 6],
        20 => ['xpMin' => 355000, 'xpMax' => 999999999, 'proficiencyBonus' => 6],
    ];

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
     * Returns the localized and HTML-encoded caption of the level.
     *
     * @param int $levelId
     * @param string|null $language
     * @return string
     */
    public static function getLevelName(int $levelId, ?string $language = null): string
    {
        $key = isset(self::LEVELS[$levelId]) ? 'level{level}' : 'Unknown level';

        return Html::encode(Yii::t('app', $key, ['level' => $levelId], $language));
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
     * @return array<int, int>
     */
    public static function getLevelIds(): array
    {
        return array_keys(self::LEVELS);
    }

    /**
     * Initializes the proficiency grid of the class editor: one row per
     * level, with the static cells (level caption and proficiency bonus)
     * filled in.
     *
     * @param array<int, string> $headers
     * @return array<int, array<int, array{value: string, is_header: bool}>>
     */
    public static function initializeProficiencyLevels(array $headers): array
    {
        $proficiencies = [];
        foreach (array_keys(self::LEVELS) as $levelId) {
            foreach ($headers as $colId => $colName) {
                $proficiencies[$levelId][$colId] = [
                    'value' => self::getStaticCellValue($levelId, $colId),
                    'is_header' => $colId === 0,
                ];
            }
        }
        return $proficiencies;
    }

    /**
     *
     * @param int $levelId
     * @param int $colId
     * @return string
     */
    private static function getStaticCellValue(int $levelId, int $colId): string
    {
        return match ($colId) {
            0 => self::getLevelName($levelId),
            1 => '+' . self::getProficiencyBonus($levelId),
            default => '',
        };
    }
}
