<?php

declare(strict_types=1);

namespace backend\tests\unit\components;

use backend\components\SqlDumpSplitter;
use backend\tests\UnitTester;

class SqlDumpSplitterTest extends \Codeception\Test\Unit
{

    protected UnitTester $tester;

    public function testSplitSimpleStatements(): void
    {
        $statements = SqlDumpSplitter::split('DROP TABLE IF EXISTS `a`; CREATE TABLE `a` (`id` int);');

        $this->assertCount(2, $statements);
        $this->assertSame('DROP TABLE IF EXISTS `a`', trim($statements[0]));
        $this->assertSame('CREATE TABLE `a` (`id` int)', trim($statements[1]));
    }

    public function testSemicolonInsideStringDoesNotSplit(): void
    {
        $statements = SqlDumpSplitter::split("INSERT INTO `t` VALUES (1, 'a;b', \"c;d\"); SELECT 1;");

        $this->assertCount(2, $statements);
    }

    public function testEscapedQuotesAndDoubledQuotes(): void
    {
        $statements = SqlDumpSplitter::split("INSERT INTO `t` VALUES ('a\\'b', 'x''y'); SELECT 2;");

        $this->assertCount(2, $statements);
        $this->assertStringContainsString("'a\\'b'", $statements[0]);
        $this->assertStringContainsString("'x''y'", $statements[0]);
    }

    public function testBacktickIdentifierWithSemicolon(): void
    {
        $statements = SqlDumpSplitter::split('SELECT * FROM `weird;name`;');

        $this->assertCount(1, $statements);
    }

    public function testCommentOnlyStatementsAreDropped(): void
    {
        $sql = "-- header comment\n\n/* plain block */;\n-- trailing\nSELECT 1;\n-- Dump completed\n";

        $statements = SqlDumpSplitter::split($sql);

        $this->assertCount(1, $statements);
        $this->assertStringContainsString('SELECT 1', $statements[0]);
    }

    public function testConditionalCommentsAreKept(): void
    {
        $sql = "/*!40101 SET NAMES utf8mb4 */;\n/*M!999999\\- enable the sandbox mode */\nSELECT 1;";

        $statements = SqlDumpSplitter::split($sql);

        $this->assertCount(2, $statements);
        $this->assertStringContainsString('SET NAMES utf8mb4', trim($statements[0]));
    }

    public function testDoubleDashWithoutSpaceIsNotAComment(): void
    {
        $statements = SqlDumpSplitter::split('SELECT 1-2-3;');

        $this->assertCount(1, $statements);
        $this->assertSame('SELECT 1-2-3', trim($statements[0]));
    }

    public function testHashLineComments(): void
    {
        $statements = SqlDumpSplitter::split("# comment\nSELECT 1;");

        $this->assertCount(1, $statements);
        $this->assertSame('SELECT 1', trim($statements[0]));
    }

    public function testUnterminatedQuoteDoesNotCrash(): void
    {
        $statements = SqlDumpSplitter::split("INSERT INTO `t` VALUES ('unfinished;");

        $this->assertCount(1, $statements);
    }

    public function testEmptyInputReturnsEmptyArray(): void
    {
        $this->assertSame([], SqlDumpSplitter::split(''));
        $this->assertSame([], SqlDumpSplitter::split("  \n\t;\n-- only comments\n"));
    }

    public function testSplitRealProjectDump(): void
    {
        $dumpFile = dirname(__DIR__, 4) . '/db.sql';
        if (!file_exists($dumpFile)) {
            $this->markTestSkipped('db.sql not found at project root.');
        }

        $dump = file_get_contents($dumpFile);
        $this->assertNotFalse($dump);

        $statements = SqlDumpSplitter::split($dump);

        $this->assertGreaterThan(1000, count($statements));
        foreach ($statements as $statement) {
            $this->assertNotSame('', trim($statement));
        }
    }
}
