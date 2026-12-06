<?php

declare(strict_types=1);

namespace common\tests\unit\helpers;

use common\helpers\LevelHelper;
use Codeception\Test\Unit;

/**
 * Run with:
 *   php vendor/bin/codecept run common/tests/unit/helpers/LevelHelperTest.php
 */
final class LevelHelperTest extends Unit
{

    public function testContainsTwentyLevels(): void
    {
        self::assertSame(range(1, 20), LevelHelper::getLevelIds());
        self::assertSame(20, LevelHelper::MAX_LEVEL);
    }

    // -------------------------------------------------------------------------
    // Level data accessors
    // -------------------------------------------------------------------------

    public function testReturnsLevelEntry(): void
    {
        $level = LevelHelper::getLevel(5);

        self::assertNotNull($level);
        self::assertSame(6500, $level['xpMin']);
        self::assertSame(14000, $level['xpMax']);
        self::assertSame(3, $level['proficiencyBonus']);
    }

    public function testReturnsNullForUnknownLevel(): void
    {
        self::assertNull(LevelHelper::getLevel(0));
        self::assertNull(LevelHelper::getLevel(21));
    }

    public function testReturnsLocalizedLevelCaption(): void
    {
        self::assertSame('Level 5', LevelHelper::getLevelName(5, 'en'));
        self::assertSame('Niveau 5', LevelHelper::getLevelName(5, 'fr'));

        $caption = LevelHelper::getLevelName(5);

        self::assertStringContainsString('5', $caption);
        self::assertStringNotContainsString('{level', $caption);

        $fallback = LevelHelper::getLevelName(21);

        self::assertNotEmpty($fallback);
        self::assertStringNotContainsString('{', $fallback);
    }

    public function testReturnsProficiencyBonusFollowingDnd5eProgression(): void
    {
        self::assertSame(2, LevelHelper::getProficiencyBonus(1));
        self::assertSame(2, LevelHelper::getProficiencyBonus(4));
        self::assertSame(3, LevelHelper::getProficiencyBonus(5));
        self::assertSame(3, LevelHelper::getProficiencyBonus(8));
        self::assertSame(4, LevelHelper::getProficiencyBonus(9));
        self::assertSame(4, LevelHelper::getProficiencyBonus(12));
        self::assertSame(5, LevelHelper::getProficiencyBonus(13));
        self::assertSame(5, LevelHelper::getProficiencyBonus(16));
        self::assertSame(6, LevelHelper::getProficiencyBonus(17));
        self::assertSame(6, LevelHelper::getProficiencyBonus(20));
        self::assertSame(0, LevelHelper::getProficiencyBonus(21));
    }

    public function testXpRangesAreContiguousAndCoverTheWholeProgression(): void
    {
        $previousXpMax = null;

        foreach (LevelHelper::getLevelIds() as $levelId) {
            $level = LevelHelper::getLevel($levelId);

            self::assertNotNull($level);

            if ($previousXpMax !== null) {
                self::assertSame($previousXpMax, $level['xpMin']);
            }
            self::assertGreaterThan($level['xpMin'], $level['xpMax']);
            $previousXpMax = $level['xpMax'];
        }
    }

    public function testInitializesProficiencyLevelsGrid(): void
    {
        $grid = LevelHelper::initializeProficiencyLevels(['Level', 'Proficiency Bonus', 'Features']);

        self::assertCount(20, $grid);
        self::assertTrue($grid[1][0]['is_header']);
        self::assertFalse($grid[1][1]['is_header']);
        self::assertSame('+2', $grid[1][1]['value']);
        self::assertSame('', $grid[3][2]['value']);
    }
}
