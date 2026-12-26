<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Adds AUTO_INCREMENT to the `id` column of the `player` table.
 *
 * The `id` column was created without AUTO_INCREMENT, causing INSERT statements
 * that omit the `id` column to fail with "Duplicate entry '0' for key 'PRIMARY'".
 */
class m261226_131716_add_auto_increment_to_player_id extends Migration
{
    public function up(): void
    {
        $this->execute('ALTER TABLE {{%player}} MODIFY `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT \'Primary key\'');
    }

    public function down(): void
    {
        $this->execute('ALTER TABLE {{%player}} MODIFY `id` int(10) unsigned NOT NULL COMMENT \'Primary key\'');
    }
}
