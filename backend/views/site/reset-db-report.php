<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $backupDatabase */
/** @var int $statements */
/** @var string $logFile */
/** @var string[] $missingTables */
/** @var string[] $unexpectedlyEmptyTables */

$this->title = 'Database restore report';
?>
<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h1><?= Html::encode($this->title) ?></h1>

                <p>
                    The database was restored from <code>db.sql</code>
                    (<?= $statements ?> statements executed), but the verification against the pre-reset
                    backup found discrepancies. The pre-reset data is kept in the backup database
                    <code><?= Html::encode($backupDatabase) ?></code>; the full table and record count log
                    was written to <code><?= Html::encode($logFile) ?></code>.
                </p>

                <?php if ($missingTables !== []): ?>
                    <h2 class="text-danger">Missing tables (<?= count($missingTables) ?>)</h2>
                    <p>These tables existed before the reset but were not created by the dump:</p>
                    <ul>
                        <?php foreach ($missingTables as $table): ?>
                            <li><code><?= Html::encode($table) ?></code></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($unexpectedlyEmptyTables !== []): ?>
                    <h2 class="text-warning">Unexpectedly empty tables (<?= count($unexpectedlyEmptyTables) ?>)</h2>
                    <p>These tables had rows before the reset and are now empty:</p>
                    <ul>
                        <?php foreach ($unexpectedlyEmptyTables as $table): ?>
                            <li><code><?= Html::encode($table) ?></code></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <p>
                    Keep the restored database, or roll back to the pre-reset backup
                    (the restored database is then dropped).
                </p>

                <p>
                    <?=
                    Html::a(
                        'Keep restored database',
                        ['site/reset-db-continue'],
                        [
                            'class' => 'btn btn-success',
                            'data' => [
                                'confirm' => "Keep the restored database and drop the backup {$backupDatabase}?",
                                'method' => 'post',
                            ],
                        ],
                    )
                    ?>
                    <?=
                    Html::a(
                        'Roll back to backup',
                        ['site/reset-db-rollback'],
                        [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => "Drop the restored database and restore the backup {$backupDatabase}?",
                                'method' => 'post',
                            ],
                        ],
                    )
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>
