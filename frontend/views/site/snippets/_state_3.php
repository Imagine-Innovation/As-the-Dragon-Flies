<?php

use common\components\AppStatus;
use common\helpers\WebResourcesHelper;
use common\models\Player;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var Player $player  */
/** @var Player[] $otherPlayers */
/** @var string $row */
/** @var string $col */
$quest = $player->quest;
$statusEnum = AppStatus::from($quest->status);
$iconInfo = $statusEnum->getIcon();
$storyRoot = WebResourcesHelper::storyRootPath($quest->story_id);
?>

<div class="<?= $row ?>">
    <div class="<?= $col ?>">
        <!-- Section 1: Resume the quest -->
        <?=
        $this->render('section1', [
            'title' => Yii::t('app/lobby', "Resume the quest '{name}'", ['name' => $quest->name]),
            'img' => Url::to("{$storyRoot}/img/{$quest->image}"),
            'paragraphs' => [
                Yii::t('app/lobby', 'Your player is currently on a quest.'),
                $iconInfo['tooltip'],
                Yii::t('app/lobby', 'Jump back into the action!'),
            ],
            'button' => [
                'url' => Url::toRoute(['quest/resume', 'uuid' => $quest->uuid]),
                'icon' => 'dnd-tower"',
                'style' => 'text-decoration mt-auto',
                'tooltip' => null,
                'title' => Yii::t('app/lobby', 'Resume the quest'),
                'isCta' => true,
            ],
        ])
        ?>
    </div>
</div>

<div class="<?= $row ?>">
    <div class="<?= $col ?>">
        <!-- Section 2: Other actions -->
        <?=
        $this->render('other-actions', [
            'player' => $player,
        ])
        ?>
    </div>
</div>

<div class="<?= $row ?>">
    <div class="<?= $col ?>">
        <!-- Section 3: Players -->
        <section id="level3">
            <?=
            $this->render('players', [
                'currentPlayer' => $player,
                'otherPlayers' => $otherPlayers,
                'nbCards' => 3,
            ])
            ?>
        </section>
    </div>
</div>
