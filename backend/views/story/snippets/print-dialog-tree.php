<?php

use yii\helpers\Html;

/* @var yii\web\View $this */
/* @var common\models\Dialog $dialog */
/* @var array<int, common\models\Dialog> $dialogIndex */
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
                <?php if ($reply->next_dialog_id && $nextDialog = ($dialogIndex[$reply->next_dialog_id] ?? $reply->nextDialog)): ?>
                    <?= $this->renderFile('@app/views/story/snippets/print-dialog-tree.php', ['dialog' => $nextDialog, 'dialogIndex' => $dialogIndex, 'visited' => $visited]) ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</ul>
