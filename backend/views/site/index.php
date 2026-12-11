<?php

use backend\components\DbRestoreManager;
use common\models\User;
use yii\helpers\Html;

use backend\widgets\ActivityGraph;

/** @var yii\web\View $this */
/** @var common\models\Quest[] $activeQuests */
/** @var common\models\Player[] $topPlayers */

$this->title = Yii::$app->name;

/** @var User|null $user */
$user = Yii::$app->user->identity;
$canResetDb = $user !== null && ($user->is_admin ?? false);
?>
<?php if ($canResetDb): ?>
<div class="row g-4">
    <div class="col-12">
        <?=
        Html::a(
            'Reset database',
            ['site/reset-db'],
            [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'This will drop and recreate the current database, then import '
                        . basename(Yii::getAlias(DbRestoreManager::DUMP_ALIAS))
                        . '. All current data will be replaced. Continue?',
                    'method' => 'post',
                ],
            ],
        )
        ?>
    </div>
</div>
<?php endif; ?>

<?= $this->renderFile('@app/views/site/snippets/kpi.php') ?>

<div class="row g-4">
    <div class="col-12 col-xxl-6" id="activeQuestsTable">
        <?= $this->renderFile('@app/views/site/ajax/active-quests.php', ['activeQuests' => $activeQuests]) ?>
    </div>

    <div class="col-12 col-xxl-6" id="top10PlayersTable">
        <?= $this->renderFile('@app/views/site/ajax/top10-players.php', ['topPlayers' => $topPlayers]) ?>
    </div>

    <div class="col-12" id="activityGraph">
        <div class="card">
            <?= ActivityGraph::widget() ?>
        </div>
    </div>
</div>
