<?php

declare(strict_types=1);

namespace common\tests\unit\helpers;

use common\helpers\LevelTable;
use Codeception\Test\Unit;

/**
 * Run with:
 *   php vendor/bin/codecept run common/tests/unit/helpers/LevelTableTest.php
 */
final class LevelTableTest extends Unit
{

    public function testContainsTwentyLevels(): void
    {
        self::assertCount(20, LevelTable::getLevels());
        self::assertSame([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20], LevelTable::getLevelIds());
        self::assertSame(20, LevelTable::MAX_LEVEL);
    }

    // -------------------------------------------------------------------------
    // XP to level id (xpMin <= xp < xpMax)
    // -------------------------------------------------------------------------

    public function testResolvesFirstLevelAtZeroXp(): void
    {
        self::assertSame(1, LevelTable::getLevelIdByXp(0));
    }

    public function testResolvesLevelBoundaries(): void
    {
        self::assertSame(1, LevelTable::getLevelIdByXp(299));
        self::assertSame(2, LevelTable::getLevelIdByXp(300));
        self::assertSame(2, LevelTable::getLevelIdByXp(899));
        self::assertSame(3, LevelTable::getLevelIdByXp(900));
        self::assertSame(5, LevelTable::getLevelIdByXp(6500));
        self::assertSame(5, LevelTable::getLevelIdByXp(13999));
        self::assertSame(6, LevelTable::getLevelIdByXp(14000));
        self::assertSame(17, LevelTable::getLevelIdByXp(225000));
        self::assertSame(18, LevelTable::getLevelIdByXp(265000));
        self::assertSame(20, LevelTable::getLevelIdByXp(355000));
    }

    public function testClampsXpBeyondLastThresholdToMaxLevel(): void
    {
        self::assertSame(20, LevelTable::getLevelIdByXp(999999999));
        self::assertSame(20, LevelTable::getLevelIdByXp(1000000000));
    }

    public function testClampsNegativeXpToFirstLevel(): void
    {
        self::assertSame(1, LevelTable::getLevelIdByXp(-1));
    }

    // -------------------------------------------------------------------------
    // Level data accessors
    // -------------------------------------------------------------------------

    public function testReturnsLevelEntry(): void
    {
        $level = LevelTable::getLevel(5);

        self::assertNotNull($level);
        self::assertSame('5th level', $level['name']);
        self::assertSame(6500, $level['xpMin']);
        self::assertSame(14000, $level['xpMax']);
        self::assertSame(3, $level['proficiencyBonus']);
    }

    public function testReturnsNullForUnknownLevel(): void
    {
        self::assertNull(LevelTable::getLevel(0));
        self::assertNull(LevelTable::getLevel(21));
    }

    public function testReturnsLevelNames(): void
    {
        self::assertSame('First level', LevelTable::getLevelName(1));
        self::assertSame('Second level', LevelTable::getLevelName(2));
        self::assertSame('Third level', LevelTable::getLevelName(3));
        self::assertSame('20th level', LevelTable::getLevelName(20));
        self::assertSame('', LevelTable::getLevelName(21));
    }

    public function testReturnsProficiencyBonusFollowingDnd5eProgression(): void
    {
        self::assertSame(2, LevelTable::getProficiencyBonus(1));
        self::assertSame(2, LevelTable::getProficiencyBonus(4));
        self::assertSame(3, LevelTable::getProficiencyBonus(5));
        self::assertSame(3, LevelTable::getProficiencyBonus(8));
        self::assertSame(4, LevelTable::getProficiencyBonus(9));
        self::assertSame(4, LevelTable::getProficiencyBonus(12));
        self::assertSame(5, LevelTable::getProficiencyBonus(13));
        self::assertSame(5, LevelTable::getProficiencyBonus(16));
        self::assertSame(6, LevelTable::getProficiencyBonus(17));
        self::assertSame(6, LevelTable::getProficiencyBonus(20));
        self::assertSame(0, LevelTable::getProficiencyBonus(21));
    }

    public function testXpRangesAreContiguousAndCoverTheWholeProgression(): void
    {
        $levels = LevelTable::getLevels();
        $previousXpMax = null;

        foreach ($levels as $level) {
            if ($previousXpMax !== null) {
                self::assertSame($previousXpMax, $level['xpMin']);
            }
            self::assertGreaterThan($level['xpMin'], $level['xpMax']);
            $previousXpMax = $level['xpMax'];
        }
    }
}
