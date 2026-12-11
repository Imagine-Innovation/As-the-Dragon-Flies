<?php

declare(strict_types=1);

namespace backend\components;

use backend\components\drivers\DriverInterface;
use backend\helpers\SqlDumpHelper;
use RuntimeException;
use Throwable;
use Yii;
use yii\base\Component;
use yii\db\Connection;

/**
 * Restores the current database from the SQL dump stored at the project root,
 * with a shadow-database backup, a table/record-count log and a verification
 * step allowing a rollback to the pre-reset state. All RDBMS-specific
 * operations are delegated to the database driver.
 */
class DbRestoreManager extends Component
{

    public const DUMP_ALIAS = '@app/../db.sql';
    public const LOG_FILE_ALIAS = '@runtime/db-restore.log';

    private DriverInterface $driver;

    /**
     * Selects the database driver matching the application connection.
     *
     * @param array<string, mixed> $config
     * @throws \InvalidArgumentException when the connection driver is not supported
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);

        $rdbms = Yii::$app->db->getDriverName();
        $this->driver = match ($rdbms) {
            'mysql' => new drivers\MySQLDriver(),
            default => throw new \InvalidArgumentException("Unknown DB engine: $rdbms"),
        };
    }

    /**
     * Creates a shadow backup database holding a full copy of every base
     * table of the current database, and logs the table names and record
     * counts of the backup. A partially created backup is dropped before the
     * exception propagates.
     *
     * @return string the name of the backup database
     * @throws RuntimeException when the backup cannot be created
     */
    public function backupCurrentDatabase(): string
    {
        $database = $this->driver->getCurrentDatabase();
        $backupDatabase = $this->buildBackupDatabaseName($database);
        $this->driver->createDatabase($backupDatabase);

        try {
            $this->driver->disableForeignKeyChecks();
            try {
                foreach ($this->driver->getTableNames($database) as $table) {
                    $this->driver->copyTable($database, $backupDatabase, $table);
                }
            } finally {
                $this->driver->enableForeignKeyChecks();
            }

            $this->appendLog([
                'phase' => 'backup',
                'database' => $database,
                'backup' => $backupDatabase,
                'tables' => $this->driver->getTableCounts($backupDatabase),
            ]);
        } catch (Throwable $exception) {
            $this->dropPartialBackup($backupDatabase);
            throw $exception;
        }

        return $backupDatabase;
    }

    /**
     * Drops a partially created backup database, best effort: a drop failure
     * is logged and never masks the exception being propagated.
     *
     * @param string $backupDatabase name of the partial backup database
     */
    private function dropPartialBackup(string $backupDatabase): void
    {
        try {
            $this->driver->dropDatabase($backupDatabase);
        } catch (Throwable $dropException) {
            Yii::warning("Failed to drop the partial backup {$backupDatabase}: "
                . $dropException->getMessage());
        }
    }

    /**
     * Drops and recreates the current database, then executes every statement
     * of the given dump file. The schema cache is flushed afterwards so the
     * application immediately sees the restored structure.
     *
     * @param string|null $dumpPath absolute path to the dump file, defaults to `db.sql` at the project root
     * @return int number of statements executed
     * @throws RuntimeException when the dump file cannot be read, holds no
     * executable statement, or a statement fails
     */
    public function restoreFromDump(?string $dumpPath = null): int
    {
        $path = $dumpPath ?? Yii::getAlias(self::DUMP_ALIAS);
        $dump = file_get_contents($path);
        if ($dump === false || $dump === '') {
            throw new RuntimeException("Unable to read SQL dump file: {$path}");
        }

        $statements = SqlDumpHelper::split($dump);
        if ($statements === []) {
            throw new RuntimeException("The SQL dump file contains no executable statements: {$path}");
        }

        $db = Yii::$app->db;
        $database = $this->driver->getCurrentDatabase();

        try {
            $this->driver->dropDatabase($database);
            $this->driver->createDatabase($database);
            $this->driver->useDatabase($database);
            $count = $this->executeStatements($db, $statements);
        } catch (Throwable $exception) {
            $db->close();
            throw $exception;
        }

        $this->appendLog(['phase' => 'import', 'database' => $database, 'dump' => $path, 'statements' => $count]);

        $db->getSchema()->refresh();
        $db->close();

        return $count;
    }

    /**
     * Compares the tables restored from the dump against the pre-reset
     * backup: tables missing from the new database, and tables that had rows
     * before the reset and are now empty.
     *
     * @param array<string, int> $expectedCounts table names and record counts from the backup
     * @return array{missing: list<string>, unexpectedlyEmpty: list<string>, extra: list<string>}
     */
    public function verifyRestore(array $expectedCounts): array
    {
        $database = $this->driver->getCurrentDatabase();
        $restoredCounts = $this->driver->getTableCounts($database);
        $comparison = self::compareTables($expectedCounts, $restoredCounts);

        $this->appendLog(['phase' => 'verify', 'database' => $database] + $comparison);

        return $comparison;
    }

    /**
     * Pure comparison of the pre-reset and post-reset table sets.
     *
     * @param array<string, int> $expectedCounts table names and record counts from the backup
     * @param array<string, int> $restoredCounts table names and record counts after the restore
     * @return array{missing: list<string>, unexpectedlyEmpty: list<string>, extra: list<string>}
     */
    public static function compareTables(array $expectedCounts, array $restoredCounts): array
    {
        $missing = [];
        $unexpectedlyEmpty = [];

        foreach ($expectedCounts as $table => $expectedCount) {
            if (!array_key_exists($table, $restoredCounts)) {
                $missing[] = $table;
                continue;
            }

            if ($restoredCounts[$table] === 0 && $expectedCount > 0) {
                $unexpectedlyEmpty[] = $table;
            }
        }

        $extra = array_diff(array_keys($restoredCounts), array_keys($expectedCounts));

        $missing = array_values($missing);
        sort($missing);
        $unexpectedlyEmpty = array_values($unexpectedlyEmpty);
        sort($unexpectedlyEmpty);
        $extra = array_values($extra);
        sort($extra);

        return [
            'missing' => $missing,
            'unexpectedlyEmpty' => $unexpectedlyEmpty,
            'extra' => $extra,
        ];
    }

    /**
     * Drops the (failed) current database and copies every table of the
     * backup database back into a fresh copy of it, then drops the backup
     * database. Tables are copied, not moved, so a failure partway through
     * leaves the backup intact and a retry can restart from scratch.
     *
     * @param string $backupDatabase name of the backup database
     * @throws RuntimeException when the rollback cannot be completed
     */
    public function restoreBackup(string $backupDatabase): void
    {
        $db = Yii::$app->db;
        $database = $this->driver->getCurrentDatabase();
        $backupTables = $this->driver->getTableNames($backupDatabase);

        $this->driver->dropDatabase($database);
        $this->driver->createDatabase($database);
        $this->driver->useDatabase($database);

        try {
            $this->driver->disableForeignKeyChecks();
            try {
                foreach ($backupTables as $table) {
                    $this->driver->copyTable($backupDatabase, $database, $table);
                }
            } finally {
                $this->driver->enableForeignKeyChecks();
            }
        } catch (Throwable $exception) {
            $this->appendLog(['phase' => 'rollback-failed', 'database' => $database,
                'backup' => $backupDatabase, 'tables' => $backupTables]);
            throw $exception;
        }

        $this->driver->dropDatabase($backupDatabase);

        $this->appendLog(['phase' => 'rollback', 'database' => $database, 'backup' => $backupDatabase,
            'tables' => $backupTables]);

        $db->getSchema()->refresh();
        $db->close();
    }

    /**
     * Drops the backup database, used once the restore is validated.
     *
     * @param string $backupDatabase name of the backup database
     */
    public function dropBackup(string $backupDatabase): void
    {
        $this->driver->dropDatabase($backupDatabase);
        $this->appendLog(['phase' => 'backup-dropped', 'backup' => $backupDatabase]);
    }

    /**
     * Acquires the restore mutex held by the driver session.
     *
     * @return bool true when the lock was acquired, false when a restore is already running
     */
    public function acquireLock(): bool
    {
        return $this->driver->acquireLock();
    }

    /**
     * Releases the restore mutex acquired by [[acquireLock()]].
     */
    public function releaseLock(): void
    {
        $this->driver->releaseLock();
    }

    /**
     * @param string $database name of the database to inspect
     * @return array<string, int> table names and record counts, alphabetically sorted
     */
    public function getTableCounts(string $database): array
    {
        return $this->driver->getTableCounts($database);
    }

    /**
     * @return string absolute path of the restore log file
     */
    public static function logFilePath(): string
    {
        return (string) Yii::getAlias(self::LOG_FILE_ALIAS);
    }

    /**
     * Builds the backup database name: the current name truncated to fit the
     * 64-character limit, plus a `_backup_YYYYMMDD_HHMMSS` suffix.
     *
     * @param string $database name of the current database
     * @return string the backup database name
     */
    private function buildBackupDatabaseName(string $database): string
    {
        $suffix = date('Ymd_His');
        $suffixLength = strlen('_backup_') + strlen($suffix);
        $maxLength = 64 - $suffixLength;

        return substr($database, 0, $maxLength) . '_backup_' . $suffix;
    }

    /**
     * @param Connection $db the database connection
     * @param list<string> $statements statements to execute, in file order
     * @return int number of statements executed
     * @throws RuntimeException when a statement fails
     */
    private function executeStatements(Connection $db, array $statements): int
    {
        $count = 0;

        foreach ($statements as $index => $statement) {
            try {
                $db->createCommand($statement)->execute();
            } catch (Throwable $exception) {
                throw new RuntimeException(
                    "Failed to execute dump statement #" . ($index + 1) . ': ' . $exception->getMessage(),
                    0,
                    $exception
                );
            }
            $count++;
        }

        return $count;
    }

    /**
     * @param array<string, mixed> $entry
     */
    private function appendLog(array $entry): void
    {
        $entry['at'] = date('c');
        $encoded = json_encode($entry);
        if ($encoded !== false) {
            @file_put_contents(self::logFilePath(), $encoded . "\n", FILE_APPEND);
        }
    }
}
