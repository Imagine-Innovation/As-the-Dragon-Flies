<?php

use common\components\AppStatus;
use common\widgets\MarkDown;
use yii\helpers\Html;

/* @var yii\web\View $this */
/* @var common\models\Story $story */
/* @var string $storyRoot */
?>
<?php if (isset($story) && isset($storyRoot)): ?>
    <h1><?= Html::encode($story->name) ?></h1>
    <div class="row g-2 d-flex"> <!-- Add d-flex to the row -->
        <?php if ($story->image): ?>
            <div class="col-md-4 d-flex align-items-stretch"> <!-- Add d-flex and align-items-stretch -->
                <img src="<?= $storyRoot ?>/img/<?= $story->image ?>" class="img-fluid object-fit-cover rounded-start w-100" alt="<?= $story->name ?>" style="max-height:200px;">
            </div>
            <div class="col-md-8 text-decoration d-flex flex-column"> <!-- Add d-flex and flex-column -->
            <?php else: ?>
                <div class="col-12 text-decoration"> <!-- Add d-flex and flex-column -->
                <?php endif; ?>
                <div class="mb-3">
                    <?= MarkDown::widget(['content' => $story->description ?? '']) ?>
                </div>
                <div class="mb-4">
                    <ul>
                        <li><span class="fw-bold"><?= Yii::t('app', 'Level Range') ?>:</span> <?= $story->min_level ?> - <?= $story->max_level ?></li>
                        <li><span class="fw-bold"><?= Yii::t('app', 'Players') ?>:</span> <?= $story->min_players ?> - <?= $story->max_players ?></li>
                        <li><span class="fw-bold">Status:</span> <?= AppStatus::from($story->status)->getLabel() ?></li>
                        <li><span class="fw-bold">Language:</span> <?= Html::encode($story->language) ?></li>
                        <?php if ($story->storyClasses): ?>
                            <li><span class="fw-bold"><?= Yii::t('app', 'Classes') ?>:</span>
                                <?= implode(', ', array_map(
                                        fn($storyClass) => Html::encode($storyClass->class->name ?? ''),
                                        $story->storyClasses
                                )) ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php if ($story->storyTags): ?>
                    <div class="story-tags mb-3">
                        <span class="fw-bold"><?= Yii::t('app', 'Tags') ?>:</span>
                        <?php foreach ($story->storyTags as $storyTag): ?>
                            <span class="badge text-bg-secondary"><?= Html::encode($storyTag->tag->name ?? '') ?></span>
                            <?php if (!empty($storyTag->tag->description)): ?>
                                <div class="ms-3 small text-muted"><?= MarkDown::widget(['content' => $storyTag->tag->description ?? '']) ?></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
