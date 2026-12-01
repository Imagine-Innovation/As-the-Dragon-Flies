<?php

use common\components\gameplay\PlayerManager;
use common\helpers\LevelTable;
use common\helpers\WebResourcesHelper;

/** @var yii\web\View $this */
/** @var common\models\Player $player */
$imgPath = WebResourcesHelper::imagePath();
$avatar = Yii::$app->session->get('avatar');
$proficiencyBonus = LevelTable::getProficiencyBonus((int) $player->level_id);

/** @var non-empty-array<string, array{code: string, name: string, score: int, modifier: int, savingThrow: int}> */
$playerAbilities = PlayerManager::getAbilitiesAndSavingThrow($player->playerAbilities, $proficiencyBonus);
?>
<div class="m-3">
    <!-- Character Info -->
    <header class="text-center">
        <img src="<?= $imgPath ?>/character/<?= $avatar ?>" alt="Avatar" class="avatar my-2">
        <h6 class="text-warning text-decoration"><?= $player->name ?></h6>
        <p class="text-muted small"><?= Yii::t('app', LevelTable::getLevelName((int) $player->level_id)) ?> <?= $player->class->name ?? Yii::t('app/game', 'unknown class') ?> <?= $player->race->name ?? Yii::t('app/game', 'unknown race') ?></p>
    </header>

    <!-- Health -->
    <!-- Health -->
    <p><?= Yii::t('app/game', 'Health') ?></p>
    <div class="progress" role="progressbar" aria-label="Hit points"
         aria-valuenow="<?= $player->hit_points ?>" aria-valuemin="0" aria-valuemax="<?= $player->max_hit_points ?>">
        <div class="progress-bar text-bg-warning"
             style="width: <?= intval((($player->hit_points ?? 0) / ($player->max_hit_points ?? 1)) * 100) ?>%">
            <?= $player->hit_points ?>/<?= $player->max_hit_points ?>
        </div>
    </div>

    <!-- Stats -->
    <div id="game-player-abilities">
        <h6 class="text-warning mt-4"><?= Yii::t('app/game', 'Abilities') ?></h6>

        <div class="row g-2">
            <?php foreach ($playerAbilities as $playerAbility): ?>
                <div class="col-4">
                    <?= $playerAbility['code'] ?> <?= $playerAbility['score'] ?>
                    <?=
                    $playerAbility['modifier'] ? (
                            $playerAbility['modifier'] > 0 ? "(+{$playerAbility['modifier']})" : "({$playerAbility['modifier']})"
                            ) : ''
                    ?>
                </div>
            <?php endforeach; ?>
            <div class="col-12 g-2 mb-2"><?= Yii::t('app/game', 'Armor Class {ac}', ['ac' => $player->armor_class]) ?></div>
        </div>
    </div>
</div>
