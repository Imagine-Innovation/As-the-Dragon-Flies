<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Dialog $dialog */
$visited ??= [];
if (in_array($dialog->id, $visited, true)) {
    return;
}
$visited[] = $dialog->id;
?>
<ul>
    <li><?= nl2br(Html::encode($dialog->text)) ?></li>
    <br>
    <?php if ($dialog->replies): ?>
        <ol>
            <?php foreach ($dialog->replies as $reply): ?>
                <li><?= nl2br(Html::encode($reply->text ?? '')) ?></li>
                <?php if ($reply->next_dialog_id): ?>
                    <?= $this->renderFile('@app/views/mission/snippets/dialog-tree.php', ['dialog' => $reply->nextDialog, 'visited' => $visited]) ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</ul>
