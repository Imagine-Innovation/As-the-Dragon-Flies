<?php

declare(strict_types=1);

use common\helpers\Utilities;
use yii\db\ColumnSchema;
use yii\db\ConstraintFinderInterface;
use yii\db\Migration;
use yii\db\Query;

class m261222_090000_add_uuid_to_user_table extends Migration
{
    private const ADDED_COLUMN_COMMENT = 'UUID (added by m261222_090000)';
    private const UUID_INDEX = 'uk_user_uuid_m261222';

    public function up(): void
    {
        $column = $this->ensureUuidColumn();
        $this->backfillUuids();

        if ($column->allowNull) {
            $this->alterColumn('{{%user}}', 'uuid', $this->string(64)->notNull()->comment($column->comment ?? 'UUID'));
        }

        if (!$this->hasUniqueUuidIndex()) {
            $this->createIndex(self::UUID_INDEX, '{{%user}}', 'uuid', true);
        }
    }

    private function ensureUuidColumn(): ColumnSchema
    {
        $table = $this->db->getTableSchema('{{%user}}', true);
        if ($table === null) {
            throw new RuntimeException('The user table does not exist.');
        }

        $column = $table->getColumn('uuid');
        if ($column === null) {
            $this->addColumn('{{%user}}', 'uuid', $this->string(64)->null()->comment(self::ADDED_COLUMN_COMMENT));
            $table = $this->db->getTableSchema('{{%user}}', true);
            $column = $table?->getColumn('uuid');
        }
        if ($column === null) {
            throw new RuntimeException('The user UUID column could not be created.');
        }

        return $column;
    }

    private function backfillUuids(): void
    {
        $rows = (new Query())->select(['id', 'uuid'])->from('{{%user}}')->all();
        $used = [];
        foreach ($rows as $row) {
            $originalUuid = (string) ($row['uuid'] ?? '');
            $uuid = strtolower($originalUuid);
            if ($uuid !== '' && !isset($used[$uuid])) {
                if ($uuid !== $originalUuid) {
                    $this->update('{{%user}}', ['uuid' => $uuid], ['id' => $row['id']]);
                }
                $used[$uuid] = true;
                continue;
            }

            do {
                $uuid = Utilities::uuidV7();
            } while (isset($used[$uuid]));

            $this->update('{{%user}}', ['uuid' => $uuid], ['id' => $row['id']]);
            $used[$uuid] = true;
        }
    }

    public function down(): void
    {
        $table = $this->db->getTableSchema('{{%user}}', true);
        $column = $table?->getColumn('uuid');
        if ($column === null) {
            return;
        }

        $this->dropMigrationIndex();
        if ($column->comment === self::ADDED_COLUMN_COMMENT) {
            $this->dropColumn('{{%user}}', 'uuid');
        }
    }

    private function dropMigrationIndex(): void
    {
        $schema = $this->db->getSchema();
        if (!$schema instanceof ConstraintFinderInterface) {
            return;
        }

        $tableName = $schema->getRawTableName('{{%user}}');
        foreach ($schema->getTableIndexes($tableName, true) as $index) {
            if ($index->name === self::UUID_INDEX) {
                $this->dropIndex(self::UUID_INDEX, '{{%user}}');
                return;
            }
        }
    }

    private function hasUniqueUuidIndex(): bool
    {
        $schema = $this->db->getSchema();
        if (!$schema instanceof ConstraintFinderInterface) {
            return false;
        }

        $tableName = $schema->getRawTableName('{{%user}}');
        foreach ($schema->getTableIndexes($tableName, true) as $index) {
            if ($index->isUnique && $index->columnNames === ['uuid']) {
                return true;
            }
        }

        return false;
    }
}
