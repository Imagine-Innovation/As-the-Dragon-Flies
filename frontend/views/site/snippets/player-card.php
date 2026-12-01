<?php

use common\helpers\LevelTable;
use common\helpers\WebResourcesHelper;
use common\models\Player;
use common\widgets\Button;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var Player $player  */
/** @var bool $current */
$imgPath = WebResourcesHelper::imagePath();
$route = $current ? 'player/update' : 'player/set-current';
?>

<div class="col">
    <?php if ($current): ?>
        <div class="position-relative">
        <?php endif; ?>
        <div class="image-card h-100">
            <div class="image-card-body" style="background-image: url('<?= $imgPath ?>/character/<?= $player->image?->file_name ?>');">
                <div class="image-card-label">
                    <h5><?= $player->name ?></h5>
                    <p class="small mb-1">
                        <?= Yii::t('app', '{age}-year-old', ['age' => $player->age]) ?>
                        <?= Yii::t('app', $player->gender === 'M' ? 'male' : 'female') ?>
                        <?= $player->race?->name ?>
                    </p>
                    <p class="small mb-0">
                        <?= Yii::t('app', LevelTable::getLevelName((int) $player->level_id)) ?> <?= $player->alignment?->name ?> <?= $player->class?->name ?>
                    </p>
                    <p></p>
                    <?=
                    Button::widget([
                        'url' => Url::toRoute([$route, 'id' => $player->id]),
                        'icon' => 'dnd-tower',
                        'style' => 'text-decoration mt-auto',
                        'tooltip' => null,
                        'title' => Yii::t('app', $current ? 'Edit' : 'Select'),
                        'isCta' => false,
                    ])
                    ;
                    ?>
                </div>
            </div>
            <?php if ($current): ?>
                <span class="position-absolute top-0 start-0 badge rounded-pill bg-primary">
                    <?= Yii::t('app', 'current') ?>
                </span>
            <?php endif; ?>
        </div>
        <?php if ($current): ?>
        </div>
    <?php endif; ?>
</div>
