<?php

declare(strict_types=1);

namespace backend\components\drivers;

interface DriverInterface
{

    /**
     * Return decoded JSON explain plan as array.
     *
     * @param string $sqlStatement
     * @return array<string,mixed>
     */
    public function getExplainPlan(string $sqlStatement): array;

    /**
     *
     * @return array<int, array<string,mixed>>
     */
    public function refreshFromEngine(): array;

    /**
     *
     * @return array{uptime:int, threadsConnected:int, slowQueries:int, queriesPerSecond:int}
     */
    public function getKPIs(): array;

    /**
     * Returns the name of the database the connection is currently using.
     *
     * @return string the current database name
     * @throws \RuntimeException when the name cannot be determined or is not a plain identifier
     */
    public function getCurrentDatabase(): string;

    /**
     * Makes the connection use the given database as its default one.
     *
     * @param string $database name of the database
     */
    public function useDatabase(string $database): void;

    /**
     * Creates a database with the driver default charset and collation.
     *
     * @param string $database name of the database to create
     */
    public function createDatabase(string $database): void;

    /**
     * Drops a database if it exists.
     *
     * @param string $database name of the database to drop
     */
    public function dropDatabase(string $database): void;

    /**
     * @param string $database name of the database to inspect
     * @return list<string> base table names, alphabetically sorted
     */
    public function getTableNames(string $database): array;

    /**
     * @param string $database name of the database to inspect
     * @return array<string, int> table names and record counts, alphabetically sorted
     */
    public function getTableCounts(string $database): array;

    /**
     * Copies one table, structure and data, from a database into another.
     *
     * @param string $sourceDatabase name of the source database
     * @param string $targetDatabase name of the target database
     * @param string $table name of the table to copy
     */
    public function copyTable(string $sourceDatabase, string $targetDatabase, string $table): void;

    /**
     * Moves one table from a database into another, dropping it from the source.
     *
     * @param string $sourceDatabase name of the source database
     * @param string $targetDatabase name of the target database
     * @param string $table name of the table to move
     */
    public function moveTable(string $sourceDatabase, string $targetDatabase, string $table): void;

    /**
     * Suspends foreign-key enforcement on the connection, allowing tables to
     * be created in an order that ignores their dependencies.
     */
    public function disableForeignKeyChecks(): void;

    /**
     * Restores foreign-key enforcement on the connection.
     */
    public function enableForeignKeyChecks(): void;

    /**
     * Opens a dedicated non-persistent connection with the application
     * credentials and selects the given database. Used to execute the dump,
     * so session settings changed by a failed import are discarded with the
     * connection instead of leaking into reused persistent connections.
     *
     * @param string $database name of the database to select
     * @return \yii\db\Connection the opened import connection
     */
    public function openImportConnection(string $database): \yii\db\Connection;

    /**
     * Acquires the database-restore mutex, so two concurrent restores cannot
     * interleave their statements.
     *
     * @return bool true when the lock was acquired, false when already held
     */
    public function acquireLock(): bool;

    /**
     * Releases the database-restore mutex acquired by [[acquireLock()]].
     */
    public function releaseLock(): void;
}
