<?php

declare(strict_types=1);

namespace backend\components;

use backend\helpers\SqlDumpHelper;
use RuntimeException;
use Throwable;
use Yii;
use yii\base\Component;
use yii\db\Connection;

/**
 * Restores the current database from the SQL dump stored at the project root,
 * with a shadow-database backup, a table/record-count log and a verification
 * step allowing a rollback to the pre-reset state.
 */
class DbRestoreManager extends Component
{

    public const DEFAULT_CHARSET = 'utf8mb4';
    public const DEFAULT_COLLATION = 'utf8mb4_unicode_ci';
    public const DUMP_ALIAS = '@app/../db.sql';
    public const LOG_FILE_ALIAS = '@runtime/db-restore.log';
    public const LOCK_NAME = 'db_restore';
    private const BACKUP_SUFFIX_FORMAT = '_backup_';
    private const DATABASE_NAME_MAX_LENGTH = 64;
    private const DATABASE_NAME_PATTERN = '/^[A-Za-z0-9_]+$/';

    /**
     * Creates a shadow backup database holding a full copy of every base
     * table of the current database, and logs the table names and record
     * counts of the backup.
     *
     * @return string the name of the backup database
     * @throws RuntimeException when the backup cannot be created
     */
    public function backupCurrentDatabase(): string
    {
        $db = $this->connection();
        $database = $this->getCurrentDatabase($db);
        $backupDatabase = $this->buildBackupDatabaseName($database);
        $this->createDatabase($backupDatabase);

        $db->createCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
        try {
            foreach ($this->getTableNames($database) as $table) {
                $this->copyTable($database, $backupDatabase, $table);
            }
        } finally {
            $db->createCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
        }

        $this->appendLog([
            'phase' => 'backup',
            'database' => $database,
            'backup' => $backupDatabase,
            'tables' => $this->getTableCounts($backupDatabase),
        ]);

        return $backupDatabase;
    }

    /**
     * Acquires the restore mutex, so two concurrent resets cannot interleave
     * their statements. The lock is held by the database session until
     * released (or the connection closes).
     *
     * @return bool true when the lock was acquired, false when a restore is already running
     */
    public function acquireLock(): bool
    {
        $result = $this->connection()
            ->createCommand("SELECT GET_LOCK('" . self::LOCK_NAME . "', 0)")
            ->queryScalar();

        return $result === 1 || $result === '1';
    }

    /**
     * Releases the restore mutex acquired by [[acquireLock()]].
     */
    public function releaseLock(): void
    {
        $this->connection()
            ->createCommand("SELECT RELEASE_LOCK('" . self::LOCK_NAME . "')")
            ->queryScalar();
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

        $db = $this->connection();
        $database = $this->getCurrentDatabase($db);

        try {
            $this->dropDatabase($database);
            $this->createDatabase($database);
            $db->createCommand("USE {$this->quote($database)}")->execute();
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
     * Compares the tables restored from the dump against the pre-reset
     * backup: tables missing from the new database, and tables that had rows
     * before the reset and are now empty.
     *
     * @param array<string, int> $expectedCounts table names and record counts from the backup
     * @return array{missing: list<string>, unexpectedlyEmpty: list<string>, extra: list<string>}
     */
    public function verifyRestore(array $expectedCounts): array
    {
        $database = $this->getCurrentDatabase($this->connection());
        $restoredCounts = $this->getTableCounts($database);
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
     * Drops the (failed) current database and moves every table of the backup
     * database back into a fresh copy of it, then drops the backup database.
     *
     * @param string $backupDatabase name of the backup database
     * @throws RuntimeException when the rollback cannot be completed
     */
    public function restoreBackup(string $backupDatabase): void
    {
        $db = $this->connection();
        $database = $this->getCurrentDatabase($db);
        $backupTables = $this->getTableNames($backupDatabase);

        $this->dropDatabase($database);
        $this->createDatabase($database);
        $db->createCommand("USE {$this->quote($database)}")->execute();

        foreach ($backupTables as $table) {
            $db->createCommand("RENAME TABLE {$this->qualified($backupDatabase, $table)}"
                . " TO {$this->qualified($database, $table)}")->execute();
        }

        $this->dropDatabase($backupDatabase);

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
        $this->dropDatabase($backupDatabase);
        $this->appendLog(['phase' => 'backup-dropped', 'backup' => $backupDatabase]);
    }

    /**
     * @return string absolute path of the restore log file
     */
    public static function logFilePath(): string
    {
        return (string) Yii::getAlias(self::LOG_FILE_ALIAS);
    }

    /**
     * @param string $database name of the database to inspect
     * @return array<string, int> table names and record counts, alphabetically sorted
     */
    public function getTableCounts(string $database): array
    {
        $counts = [];

        foreach ($this->getTableNames($database) as $table) {
            $result = $this->connection()
                ->createCommand("SELECT COUNT(*) FROM {$this->qualified($database, $table)}")
                ->queryScalar();
            $counts[$table] = is_int($result) ? $result : (int) $result;
        }

        ksort($counts);

        return $counts;
    }

    /**
     * Builds the backup database name: the current name truncated to fit the
     * MySQL 64-character limit, plus a `_backup_YYYYMMDD_HHMMSS` suffix.
     *
     * @param string $database name of the current database
     * @return string the backup database name
     */
    private function buildBackupDatabaseName(string $database): string
    {
        $suffix = date('Ymd_His');
        $maxLength = self::DATABASE_NAME_MAX_LENGTH - strlen(self::BACKUP_SUFFIX_FORMAT) - strlen($suffix);

        return substr($database, 0, $maxLength) . self::BACKUP_SUFFIX_FORMAT . $suffix;
    }

    /**
     * Creates a database with the default charset and collation.
     *
     * @param string $database name of the database to create
     */
    private function createDatabase(string $database): void
    {
        $this->connection()->createCommand('CREATE DATABASE ' . $this->quote($database)
            . ' CHARACTER SET ' . self::DEFAULT_CHARSET
            . ' COLLATE ' . self::DEFAULT_COLLATION)->execute();
    }

    /**
     * Drops a database if it exists.
     *
     * @param string $database name of the database to drop
     */
    private function dropDatabase(string $database): void
    {
        $this->connection()->createCommand('DROP DATABASE IF EXISTS ' . $this->quote($database))->execute();
    }

    /**
     * Copies one table, structure and data, from a database into another.
     * The structure is recreated from `SHOW CREATE TABLE` so that foreign-key
     * definitions survive the backup (`CREATE TABLE ... LIKE` drops them).
     *
     * @param string $sourceDatabase name of the source database
     * @param string $backupDatabase name of the target database
     * @param string $table name of the table to copy
     * @throws RuntimeException when the table definition cannot be read
     */
    private function copyTable(string $sourceDatabase, string $backupDatabase, string $table): void
    {
        $db = $this->connection();
        $source = $this->qualified($sourceDatabase, $table);
        $backup = $this->qualified($backupDatabase, $table);

        $row = $db->createCommand("SHOW CREATE TABLE {$source}")->queryOne();
        $definition = is_array($row) ? ($row['Create Table'] ?? null) : null;
        $definition = is_string($definition) ? $definition : '';
        $backupDefinition = preg_replace(
            '/^CREATE TABLE\s+`[^`]+`/',
            "CREATE TABLE {$backup}",
            $definition,
            1
        );

        if (!is_string($backupDefinition) || $backupDefinition === '') {
            throw new RuntimeException("Unable to read the definition of table {$table}.");
        }

        $db->createCommand($backupDefinition)->execute();
        $db->createCommand("INSERT INTO {$backup} SELECT * FROM {$source}")->execute();
    }

    /**
     * @return list<string> base table names of the database, alphabetically sorted
     */
    private function getTableNames(string $database): array
    {
        $rows = $this->connection()
            ->createCommand("SHOW FULL TABLES FROM {$this->quote($database)}"
                . " WHERE Table_type = 'BASE TABLE'")
            ->queryColumn();

        $names = [];
        foreach ($rows as $row) {
            if (is_string($row)) {
                $names[] = $row;
            }
        }
        sort($names);

        return $names;
    }

    /**
     * @param string $database name of the database
     * @param string $table name of the table
     * @return string the backtick-qualified `database`.`table` identifier
     */
    private function qualified(string $database, string $table): string
    {
        return $this->quote($database) . '.' . $this->quote($table);
    }

    /**
     * @param string $identifier a database or table name
     * @return string the backtick-quoted identifier, inner backticks doubled
     */
    private function quote(string $identifier): string
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }

    /**
     * @param Connection $db the database connection
     * @return string the current database name
     * @throws RuntimeException when the connection has no current database,
     * or its name is not a plain identifier
     */
    private function getCurrentDatabase(Connection $db): string
    {
        $result = $db->createCommand('SELECT DATABASE()')->queryScalar();
        $database = is_string($result) ? $result : '';

        if ($database === ''
            || preg_match(self::DATABASE_NAME_PATTERN, $database) !== 1
        ) {
            throw new RuntimeException("Invalid current database name: {$database}");
        }

        return $database;
    }

    /**
     * @return Connection the application database connection
     */
    private function connection(): Connection
    {
        return Yii::$app->db;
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
