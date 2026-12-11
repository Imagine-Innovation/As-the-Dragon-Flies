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
 * Restores the current database by dropping it, recreating it and importing
 * the SQL dump stored at the project root.
 */
class DbRestoreManager extends Component
{

    public const DEFAULT_CHARSET = 'utf8mb4';
    public const DEFAULT_COLLATION = 'utf8mb4_unicode_ci';
    public const DUMP_ALIAS = '@app/../db.sql';

    /**
     * Drop and recreate the current database, then execute every statement of
     * the given dump file. The schema cache is flushed afterwards so the
     * application immediately sees the restored structure.
     *
     * @param string|null $dumpPath absolute path to the dump file, defaults to `db.sql` at the project root
     * @return int number of statements executed
     * @throws RuntimeException when the dump file cannot be read or a statement fails
     */
    public function restoreFromDump(?string $dumpPath = null): int
    {
        $path = $dumpPath ?? Yii::getAlias(self::DUMP_ALIAS);
        $dump = file_get_contents($path);
        if ($dump === false || $dump === '') {
            throw new RuntimeException("Unable to read SQL dump file: {$path}");
        }

        $db = Yii::$app->db;
        $database = $this->getCurrentDatabase($db);
        $quoted = '`' . str_replace('`', '``', $database) . '`';

        $db->createCommand("DROP DATABASE IF EXISTS {$quoted}")->execute();
        $db->createCommand("CREATE DATABASE {$quoted} CHARACTER SET " . self::DEFAULT_CHARSET
            . ' COLLATE ' . self::DEFAULT_COLLATION)->execute();
        $db->createCommand("USE {$quoted}")->execute();

        $count = 0;
        foreach (SqlDumpHelper::split($dump) as $index => $statement) {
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

        $db->getSchema()->refresh();
        $db->close();

        return $count;
    }

    /**
     * Returns the name of the database the connection is currently using.
     *
     * @param Connection $db the database connection
     * @return string the current database name
     * @throws RuntimeException when the connection has no current database
     */
    private function getCurrentDatabase(Connection $db): string
    {
        $result = $db->createCommand('SELECT DATABASE()')->queryScalar();
        $database = is_string($result) ? $result : '';

        if ($database === '') {
            throw new RuntimeException('Unable to determine the current database name.');
        }

        return $database;
    }
}
