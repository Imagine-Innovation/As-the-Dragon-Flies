<?php

use common\components\AppStatus;
use common\widgets\MarkDown;
use yii\helpers\Html;

/* @var yii\web\View $this */
/* @var common\models\Outcome[] $outcomes */
?>

<?php if (isset($outcomes)): ?>
    <?php foreach ($outcomes as $outcome): ?>
        <div class="outcome-item border p-2 mb-2">
            <span class="fw-bold"><?= Html::encode($outcome->name) ?></span> (status: <?= AppStatus::from($outcome->status)->getLabel() ?>)
            <?php if ($outcome->description): ?>
                <?= MarkDown::widget(['content' => $outcome->description ?? '']) ?>
            <?php endif; ?>
            <?php if ($outcome->gained_xp): ?>
                <span class="badge text-bg-warning"><?= Yii::t('app', 'XP Gained') ?>: <?= $outcome->gained_xp ?></span>
            <?php endif; ?>
            <?php if ($outcome->gained_gp): ?>
                <span class="badge text-bg-warning"><?= Yii::t('app', 'GP Gained') ?>: <?= $outcome->gained_gp ?></span>
            <?php endif; ?>
            <?php if ($outcome->item_id): ?>
                <span class="badge text-bg-info"><?= Yii::t('app', 'Item Gained') ?>: <?= Html::encode($outcome->item->name ?? '') ?></span>
            <?php endif; ?>
            <?php if ($outcome->hp_loss_dice && $outcome->hp_loss_dice != '0'): ?>
                <span class="badge text-bg-danger"><?= Yii::t('app', 'HP Loss') ?>: <?= $outcome->hp_loss_dice ?></span>
            <?php endif; ?>
            <?php if ($outcome->next_mission_id): ?>
                <p><span class="fw-bold"><?= Yii::t('app', 'Next mission') ?></span>: <?= Html::encode($outcome->nextMission->name ?? '') ?></p>
            <?php endif; ?>
            <?php if ($outcome->dialogs): ?>
                <?php $outcomeDialogs = []; ?>
                <?php foreach ($outcome->dialogs as $outcomeDialog): ?>
                    <?php $outcomeDialogs[$outcomeDialog->id] = $outcomeDialog; ?>
                <?php endforeach; ?>
                <?php foreach ($outcome->dialogs as $dialog): ?>
                    <h6><?= Yii::t('app', 'Dialog') ?></h6>
                    <div class="dialog-tree">
                        <?= $this->renderFile('@app/views/story/snippets/print-dialog-tree.php', ['dialog' => $dialog, 'dialogIndex' => $outcomeDialogs]) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
