<?php

declare(strict_types=1);

use common\helpers\Utilities;
use yii\db\ColumnSchema;
use yii\db\ConstraintFinderInterface;
use yii\db\Migration;
use yii\db\Query;

class m261222_090000_add_uuid_to_user_table extends Migration
{
    public function up(): void
    {
        $column = $this->ensureUuidColumn();
        $this->backfillUuids();

        if ($column->allowNull) {
            $this->alterColumn('{{%user}}', 'uuid', $this->string(64)->notNull()->comment('UUID'));
        }

        if (!$this->hasUniqueUuidIndex()) {
            $this->createIndex('uk_user', '{{%user}}', 'uuid', true);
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
            $this->addColumn('{{%user}}', 'uuid', $this->string(64)->null()->comment('UUID'));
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
                $uuid = Utilities::uuid7();
            } while (isset($used[$uuid]));

            $this->update('{{%user}}', ['uuid' => $uuid], ['id' => $row['id']]);
            $used[$uuid] = true;
        }
    }

    public function down(): void
    {
        $table = $this->db->getTableSchema('{{%user}}', true);
        if ($table?->getColumn('uuid') === null) {
            return;
        }

        $schema = $this->db->getSchema();
        if ($schema instanceof ConstraintFinderInterface) {
            $tableName = $schema->getRawTableName('{{%user}}');
            foreach ($schema->getTableIndexes($tableName, true) as $index) {
                if ($index->name === 'uk_user') {
                    $this->dropIndex('uk_user', '{{%user}}');
                    break;
                }
            }
        }

        $this->dropColumn('{{%user}}', 'uuid');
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
