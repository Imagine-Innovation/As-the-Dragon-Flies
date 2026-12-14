<?php

declare(strict_types=1);

namespace backend\components\drivers;

use backend\components\drivers\DriverInterface;
use backend\models\DbMonitor;
use RuntimeException;
use Yii;
use yii\db\Connection;

/**
 *
 *
 * Before you sttart, vérify you have coorecly configured my.ini (Windows) or my.conf (Linux)
 *
 * Edit your MariaDB config file:
 *      Linux : /etc/my.cnf or /etc/mysql/my.cnf
 *      Windows : C:\Program Files\MariaDB XX\data\my.ini
 * Add:
 * [mysqld]
 * performance_schema=ON
 * performance_schema_events_statements_history_long_size=10000
 *
 * Save and restart MariaDB/mySQL
 *
 * Below is a fully ready-to-paste SQL script that correctly enables Performance Schema, statement instruments,
 * statement consumers, and history tables required to populate:
 *
 * events_statements_history
 * events_statements_history_long
 * events_statements_current
 * Digest tables
 *
 * This script reflects MariaDB/MySQL mechanics documented in Performance Schema configuration guides, which explain
 * that BOTH instruments and consumers must be enabled for the history tables to populate.
 * It also relies on the documented variable performance_schema_events_statements_history_long_size, which configures
 * the number of rows stored in history_long at startup.
 * -- ==========================================================
 * -- FULL PERFORMANCE SCHEMA PROFILING ACTIVATION
 *   -- Works for MySQL / MariaDB (including XAMPP installations)
 * -- ==========================================================
 *
 * -- ----------------------------------------------------------
 * -- 1. ENABLE ALL STATEMENT INSTRUMENTS
 * -- These capture the actual SQL events.
 * -- ----------------------------------------------------------
 * UPDATE performance_schema.setup_instruments
 * SET ENABLED = 'YES', TIMED = 'YES'
 * WHERE NAME LIKE 'statement%';
 *
 * -- ----------------------------------------------------------
 * -- 2. ENABLE STAGE INSTRUMENTS (optional but very useful)
 * -- Shows parse/optimize/execute phases.
 * -- ----------------------------------------------------------
 * UPDATE performance_schema.setup_instruments
 * SET ENABLED = 'YES', TIMED = 'YES'
 * WHERE NAME LIKE 'stage%';
 *
 * -- ----------------------------------------------------------
 * -- 3. ENABLE WAIT INSTRUMENTS (optional)
 * -- Helps understand lock waits, I/O waits, mutex waits.
 * -- ----------------------------------------------------------
 * UPDATE performance_schema.setup_instruments
 * SET ENABLED = 'YES', TIMED = 'YES'
 * WHERE NAME LIKE 'wait%';
 *
 * -- ----------------------------------------------------------
 * -- 4. ENABLE CONSUMERS FOR STATEMENT HISTORY
 * -- WITHOUT THESE, history tables remain EMPTY.
 * -- (This is the #1 reason your tables were empty.)
 * -- ----------------------------------------------------------
 * UPDATE performance_schema.setup_consumers
 * SET ENABLED = 'YES'
 * WHERE NAME IN (
 * 'events_statements_current',
 * 'events_statements_history',
 * 'events_statements_history_long',
 * 'statements_digest',
 * 'events_statements_summary_by_digest'
 * );
 *
 * -- ----------------------------------------------------------
 * -- 5. ENABLE OTHER USEFUL CONSUMERS (optional)
 * -- These enrich diagnostic detail.
 * -- ----------------------------------------------------------
 * UPDATE performance_schema.setup_consumers
 * SET ENABLED = 'YES'
 * WHERE NAME IN (
 * 'events_waits_current',
 * 'events_waits_history',
 * 'events_waits_history_long',
 * 'events_stages_current',
 * 'events_stages_history',
 * 'events_stages_history_long'
 * );
 *
 * -- ----------------------------------------------------------
 * -- 6. VERIFY EVERYTHING IS ENABLED
 * -- ----------------------------------------------------------
 * SELECT * FROM performance_schema.setup_consumers;
 * SELECT * FROM performance_schema.setup_instruments
 * WHERE ENABLED = 'YES'
 * ORDER BY NAME;
 *
 * -- ----------------------------------------------------------
 * -- 7. TEST: RUN A FEW STATEMENTS, THEN CHECK HISTORY
 * -- ----------------------------------------------------------
 * SELECT 1;
 * SELECT SLEEP(0.3);
 * SELECT * FROM performance_schema.events_statements_history_long
 * ORDER BY event_id DESC
 * LIMIT 5;
 *
 */
class MySQLDriver implements DriverInterface
{

    const SECONDS_TO_PICO = 1000 * 1000 * 1000 * 1000;
    const MILLI_SECONDS_TO_PICO = 1000 * 1000 * 1000;
    const MAX_PICO_SECONDS = 9000000000000000000;

    public const DEFAULT_CHARSET = 'utf8mb4';
    public const DEFAULT_COLLATION = 'utf8mb4_unicode_ci';
    private const LOCK_NAME = 'db_restore';
    private const DATABASE_NAME_PATTERN = '/^[^`]+$/';

    private ?Connection $lockConnection = null;

    /**
     * Returns the name of the database the connection is currently using.
     *
     * @return string the current database name
     * @throws RuntimeException when the name cannot be determined or is not a
     * safely backtick-quotable identifier (empty or containing a backtick)
     */
    public function getCurrentDatabase(): string
    {
        $result = Yii::$app->db->createCommand('SELECT DATABASE()')->queryScalar();
        $database = is_string($result) ? $result : '';

        if ($database === ''
            || preg_match(self::DATABASE_NAME_PATTERN, $database) !== 1
        ) {
            throw new RuntimeException("Invalid current database name: {$database}");
        }

        return $database;
    }

    /**
     * Makes the connection use the given database as its default one.
     *
     * @param string $database name of the database
     */
    public function useDatabase(string $database): void
    {
        Yii::$app->db->createCommand('USE ' . $this->quote($database))->execute();
    }

    /**
     * Creates a database with the driver default charset and collation.
     *
     * @param string $database name of the database to create
     */
    public function createDatabase(string $database): void
    {
        Yii::$app->db->createCommand('CREATE DATABASE ' . $this->quote($database)
            . ' CHARACTER SET ' . self::DEFAULT_CHARSET
            . ' COLLATE ' . self::DEFAULT_COLLATION)->execute();
    }

    /**
     * Drops a database if it exists.
     *
     * @param string $database name of the database to drop
     */
    public function dropDatabase(string $database): void
    {
        Yii::$app->db->createCommand('DROP DATABASE IF EXISTS ' . $this->quote($database))->execute();
    }

    /**
     * @param string $database name of the database to inspect
     * @return list<string> base table names, alphabetically sorted
     */
    public function getTableNames(string $database): array
    {
        $rows = Yii::$app->db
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
     * @param string $database name of the database to inspect
     * @return array<string, int> table names and record counts, alphabetically sorted
     */
    public function getTableCounts(string $database): array
    {
        $counts = [];

        foreach ($this->getTableNames($database) as $table) {
            $result = Yii::$app->db
                ->createCommand("SELECT COUNT(*) FROM {$this->qualified($database, $table)}")
                ->queryScalar();
            $counts[$table] = is_int($result) ? $result : (int) $result;
        }

        ksort($counts);

        return $counts;
    }

    /**
     * Copies one table, structure and data, from a database into another.
     * The structure is recreated from `SHOW CREATE TABLE` so that foreign-key
     * definitions survive the copy (`CREATE TABLE ... LIKE` drops them).
     *
     * @param string $sourceDatabase name of the source database
     * @param string $targetDatabase name of the target database
     * @param string $table name of the table to copy
     * @throws RuntimeException when the table definition cannot be read
     */
    public function copyTable(string $sourceDatabase, string $targetDatabase, string $table): void
    {
        $source = $this->qualified($sourceDatabase, $table);
        $target = $this->qualified($targetDatabase, $table);
        $db = Yii::$app->db;

        $row = $db->createCommand("SHOW CREATE TABLE {$source}")->queryOne();
        $definition = is_array($row) ? ($row['Create Table'] ?? null) : null;
        $definition = is_string($definition) ? $definition : '';
        $targetDefinition = preg_replace(
            '/^CREATE TABLE\s+`[^`]+`/',
            "CREATE TABLE {$target}",
            $definition,
            1
        );

        if (!is_string($targetDefinition) || $targetDefinition === '') {
            throw new RuntimeException("Unable to read the definition of table {$table}.");
        }

        $db->createCommand($targetDefinition)->execute();
        $db->createCommand("INSERT INTO {$target} SELECT * FROM {$source}")->execute();
    }

    /**
     * Moves one table from a database into another, dropping it from the source.
     *
     * @param string $sourceDatabase name of the source database
     * @param string $targetDatabase name of the target database
     * @param string $table name of the table to move
     */
    public function moveTable(string $sourceDatabase, string $targetDatabase, string $table): void
    {
        Yii::$app->db->createCommand('RENAME TABLE '
            . $this->qualified($sourceDatabase, $table)
            . ' TO ' . $this->qualified($targetDatabase, $table))->execute();
    }

    /**
     * Suspends foreign-key enforcement on the connection, allowing tables to
     * be created in an order that ignores their dependencies.
     */
    public function disableForeignKeyChecks(): void
    {
        Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    }

    /**
     * Restores foreign-key enforcement on the connection.
     */
    public function enableForeignKeyChecks(): void
    {
        Yii::$app->db->createCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
    }

    /**
     * Acquires the database-restore mutex on a dedicated connection, so two
     * concurrent restores cannot interleave their statements. The lock is
     * held by its own connection and therefore survives the closing of the
     * shared application connection during the import.
     *
     * @return bool true when the lock was acquired, false when already held
     */
    public function acquireLock(): bool
    {
        $this->lockConnection = $this->createLockConnection();
        $result = $this->lockConnection
            ->createCommand('SELECT GET_LOCK(:name, 0)', [':name' => self::LOCK_NAME])
            ->queryScalar();
        $acquired = $result === 1 || $result === '1';

        if (!$acquired) {
            $this->lockConnection->close();
            $this->lockConnection = null;
        }

        return $acquired;
    }

    /**
     * Releases the database-restore mutex acquired by [[acquireLock()]] and
     * closes its dedicated connection.
     */
    public function releaseLock(): void
    {
        if ($this->lockConnection === null) {
            return;
        }

        try {
            $this->lockConnection
                ->createCommand('SELECT RELEASE_LOCK(:name)', [':name' => self::LOCK_NAME])
                ->queryScalar();
        } finally {
            $this->lockConnection->close();
            $this->lockConnection = null;
        }
    }

    /**
     * Opens a dedicated connection with the same credentials as the shared
     * application connection, used only to hold the restore mutex.
     *
     * @return Connection the opened lock connection
     */
    private function createLockConnection(): Connection
    {
        return $this->createConnection();
    }

    /**
     * Opens a dedicated non-persistent connection with the application
     * credentials and selects the given database. Used to execute the dump:
     * session settings changed by a failed import are discarded with the
     * connection instead of leaking into reused persistent connections.
     *
     * @param string $database name of the database to select
     * @return Connection the opened import connection
     */
    public function openImportConnection(string $database): Connection
    {
        $connection = $this->createConnection();
        $connection->createCommand('USE ' . $this->quote($database))->execute();

        return $connection;
    }

    /**
     * Opens a non-persistent connection with the same credentials as the
     * shared application connection.
     *
     * @return Connection the opened connection
     */
    private function createConnection(): Connection
    {
        $db = Yii::$app->db;
        $connection = new Connection([
            'dsn' => $db->dsn,
            'username' => $db->username,
            'password' => $db->password,
            'charset' => $db->charset,
            'enableSchemaCache' => false,
        ]);
        $connection->open();

        return $connection;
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
     * Returns the last known real SQL query for a given digest.
     *
     * @param string $hash Hexadecimal digest string from Performance Schema
     * @return string|null
     */
    private function getLastQueryByDigest(string $hash): ?string
    {
        $sql = "SELECT sql_text "
                . "FROM performance_schema.events_statements_history_long "
                . "WHERE digest = :hash "
                . "ORDER BY event_id DESC "
                . "LIMIT 1";

        $row = Yii::$app->db->createCommand($sql, [
                    ':hash' => $hash,
                ])->queryOne();

        $sql = $row['sql_text'];
        return is_string($sql) ? (string) $sql : null;
    }

    /**
     * Return decoded JSON explain plan as array.
     *
     * @param string $sqlStatement
     * @return array<string,mixed>
     */
    public function getExplainPlan(string $sqlStatement): array
    {
        try {
            /** @var array{EXPLAIN?:string}|false $result */
            $result = Yii::$app->db
                    ->createCommand('EXPLAIN FORMAT=JSON ' . $sqlStatement)
                    ->queryOne();
        } catch (\Throwable $e) {
            return ['error' => $e->getMessage()];
        }

        if (!is_array($result) || !isset($result['EXPLAIN'])) {
            return [];
        }

        /** @var array<string,mixed> $decoded */
        $decoded = json_decode($result['EXPLAIN'], true);
        return $decoded;
    }

    /**
     *
     * @return int Server uptime in seconds
     */
    private function getServerUptimeSeconds(): int
    {
        $db = Yii::$app->db;
        $sqlStatement = "SELECT variable_value AS uptime "
                . "FROM information_schema.global_status "
                . "WHERE variable_name = 'Uptime'";

        $dbServer = $db->createCommand($sqlStatement)->queryOne();

        return isset($dbServer['uptime']) ? (int) $dbServer['uptime'] : 0;
    }

    /**
     *
     * @param int $serverUptimeSeconds Database engine uptime in seconds
     * @param int $observationWindow Observation window in seconds. Default = 1 hour
     * @return array<int, array<string,mixed>>
     */
    private function getStatementHistory(int $serverUptimeSeconds, int $observationWindow = 3600): array
    {
        $db = Yii::$app->db;
        $schema = $db->getSchema();
        Yii::debug(print_r($schema, true));
        $schemaName = $db->getSchema()->defaultSchema ?? 'dnd';
        // TIMER_START is in picoseconds since the server started: only consider statements
        // started within the observation window (0 if the engine started within that window).
        // The cutoff is converted to picoseconds in SQL: doing it in PHP would overflow
        // PHP's int range on uptimes beyond ~104 days and lose the exact cutoff.
        $cutoffSeconds = max($serverUptimeSeconds - $observationWindow, 0);

        Yii::debug("getStatementHistory - serverUptimeSeconds=$serverUptimeSeconds, schemaName=$schemaName, cutoffSeconds=$cutoffSeconds");

        $sqlStatement = "SELECT "
                . "AVG(TIMER_WAIT)/" . self::MILLI_SECONDS_TO_PICO . "  AS avg_runtime_ms, "
                . "MAX(TIMER_START) AS last_start, "
                . "COUNT(*) AS count, "
                . "DIGEST AS hash
                FROM performance_schema.events_statements_history_long
                WHERE "
                . "CURRENT_SCHEMA='{$schemaName}' "
                . "AND SQL_TEXT not like '%performance_schema%' "
                . "AND SQL_TEXT not like '%information_schema%' "
                . "AND EVENT_NAME in ('statement/sql/select', 'statement/sql/update', 'statement/sql/insert', 'statement/sql/delete') "
                . "AND TIMER_START > GREATEST($cutoffSeconds, 0) * " . self::SECONDS_TO_PICO . "
                GROUP BY DIGEST";

        return $db->createCommand($sqlStatement)->queryAll();
    }

    /**
     *
     * @return array<int, array<string,mixed>>
     */
    public function refreshFromEngine(): array
    {
        if (!$this->isPerformanceSchemaConfigured()) {
            $this->initPerformanceSchema();
        }

        $serverUptimeSeconds = $this->getServerUptimeSeconds();
        $statementHistory = $this->getStatementHistory($serverUptimeSeconds, 3600);

        $dbMonitor = [];
        foreach ($statementHistory as $statement) {
            $hash = is_string($statement['hash']) ? (string) $statement['hash'] : '';
            $sql = $this->getLastQueryByDigest($hash);
            $lastStart = $statement['last_start'];
            // TIMER_START saturates at the timer's maximum on long uptimes and can exceed
            // PHP's int range: compare as float and clamp instead of casting directly.
            $lastSeen = is_numeric($lastStart) ? (int) min((float) $lastStart, (float) self::MAX_PICO_SECONDS) : 0;
            if ($sql) {
                $dbMonitor[] = [
                    'sql_text' => $sql,
                    'hash' => $hash,
                    'avg_runtime_ms' => $statement['avg_runtime_ms'],
                    'calls_last_hour' => $statement['count'],
                    'last_seen' => $lastSeen,
                ];
            }
        }
        return $dbMonitor;
    }

    /**
     *
     * @param array<string, mixed> $kpis
     * @param string $kpiName
     * @return int
     */
    private function intValue(array $kpis, string $kpiName): int
    {
        if (isset($kpis[$kpiName]) && is_numeric($kpis[$kpiName])) {
            return (int) $kpis[$kpiName];
        }
        return 0;
    }

    /**
     *
     * @return array{uptime:int, threadsConnected:int, slowQueries:int, queriesPerSecond:int}
     */
    public function getKPIs(): array
    {
        /** @var array<int, array{Variable_name: string, Value: string|int}> $globalVars */
        $globalVars = Yii::$app->db->createCommand("SHOW GLOBAL STATUS WHERE Variable_name "
                        . "IN ('Uptime', 'Threads_connected', 'Slow_queries', 'Questions')")->queryAll();

        $kpis = [];
        foreach ($globalVars as $var) {
            $kpis[$var['Variable_name']] = $var['Value'];
        }

        return [
            'uptime' => $this->intValue($kpis, 'Uptime'),
            'threadsConnected' => $this->intValue($kpis, 'Threads_connected'),
            'slowQueries' => $this->intValue($kpis, 'Slow_queries'),
            'queriesPerSecond' => $this->intValue($kpis, 'Questions'),
        ];
    }

    /**
     *
     * @param string $name
     * @return int
     */
    private function enableInstruments(string $name): int
    {
        $db = Yii::$app->db;
        $updateStatement = "UPDATE performance_schema.setup_instruments "
                . "SET ENABLED = 'YES', TIMED = 'YES' "
                . "WHERE NAME LIKE :name";
        $rowsAffected = (int) $db->createCommand($updateStatement, [':name' => $name])->execute();

        return $rowsAffected;
    }

    /**
     *
     * @return void
     */
    private function initPerformanceSchema(): void
    {
        // 1. ENABLE ALL STATEMENT INSTRUMENTS: These capture the actual SQL events.
        $this->enableInstruments('statement%');

        // 2. ENABLE STAGE INSTRUMENTS (optional but very useful): Shows parse/optimize/execute phases.
        $this->enableInstruments('stage%');

        // 3. ENABLE WAIT INSTRUMENTS (optional): Helps understand lock waits, I/O waits, mutex waits.
        $this->enableInstruments('wait%');

        // 4. ENABLE CONSUMERS FOR STATEMENT HISTORY WITHOUT THESE, history tables remain EMPTY.
        $enableConsumersForStatement = "UPDATE performance_schema.setup_consumers
            SET ENABLED = 'YES'
            WHERE NAME IN (
                'events_statements_current', 'events_statements_history',
                'events_statements_history_long', 'statements_digest',
                'events_statements_summary_by_digest',
                'events_waits_current', 'events_waits_history', 'events_waits_history_long',
                'events_stages_current', 'events_stages_history', 'events_stages_history_long'
            )";
        Yii::$app->db->createCommand($enableConsumersForStatement)->execute();
    }

    /**
     *
     * @return bool
     */
    private function isPerformanceSchemaConfigured(): bool
    {
        $db = Yii::$app->db;

        /** @var array{Value?:string}|false $consumer */
        $consumer = $db->createCommand("select enabled from performance_schema.setup_consumers"
                        . " where name='events_statements_history_long'")
                ->queryOne();

        return (isset($consumer['enabled']) && $consumer['enabled'] === 'YES');
    }
}
