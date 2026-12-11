<?php

declare(strict_types=1);

namespace backend\tests\unit\components;

use backend\components\DbRestoreManager;
use backend\tests\UnitTester;

class DbRestoreManagerTest extends \Codeception\Test\Unit
{

    protected UnitTester $tester;

    /**
     * Ensures a restore matching the backup produces no findings.
     */
    public function testIdenticalTablesProduceNoFindings(): void
    {
        $expected = ['player' => 10, 'quest' => 3];
        $restored = ['player' => 10, 'quest' => 3];

        $comparison = DbRestoreManager::compareTables($expected, $restored);

        $this->assertSame([], $comparison['missing']);
        $this->assertSame([], $comparison['unexpectedlyEmpty']);
        $this->assertSame([], $comparison['extra']);
    }

    /**
     * Ensures a table present in the backup but absent from the restore is reported as missing.
     */
    public function testMissingTableIsReported(): void
    {
        $comparison = DbRestoreManager::compareTables(['player' => 10, 'quest' => 3], ['player' => 10]);

        $this->assertSame(['quest'], $comparison['missing']);
    }

    /**
     * Ensures a table that had rows before the reset and is now empty is reported.
     */
    public function testUnexpectedlyEmptyTableIsReported(): void
    {
        $comparison = DbRestoreManager::compareTables(['player' => 10], ['player' => 0]);

        $this->assertSame(['player'], $comparison['unexpectedlyEmpty']);
    }

    /**
     * Ensures a table that was already empty before the reset is not reported.
     */
    public function testEmptyBeforeAndAfterIsNotReported(): void
    {
        $comparison = DbRestoreManager::compareTables(['access_log' => 0], ['access_log' => 0]);

        $this->assertSame([], $comparison['unexpectedlyEmpty']);
        $this->assertSame([], $comparison['missing']);
    }

    /**
     * Ensures restored tables absent from the backup are reported as extra.
     */
    public function testExtraTableIsReported(): void
    {
        $comparison = DbRestoreManager::compareTables(['player' => 10], ['player' => 10, 'migration' => 5]);

        $this->assertSame(['migration'], $comparison['extra']);
    }

    /**
     * Ensures empty inputs produce no findings and no errors.
     */
    public function testEmptyInputsProduceNoFindings(): void
    {
        $comparison = DbRestoreManager::compareTables([], []);

        $this->assertSame([], $comparison['missing']);
        $this->assertSame([], $comparison['unexpectedlyEmpty']);
        $this->assertSame([], $comparison['extra']);
    }

    /**
     * Ensures a completely failed restore (no tables) reports every backup table as missing.
     */
    public function testFailedRestoreReportsAllTablesMissing(): void
    {
        $comparison = DbRestoreManager::compareTables(['b' => 2, 'a' => 1], []);

        $this->assertSame(['a', 'b'], $comparison['missing']);
        $this->assertSame([], $comparison['unexpectedlyEmpty']);
    }
}
