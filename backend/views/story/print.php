<?php

use common\components\AppStatus;
use common\helpers\WebResourcesHelper;
use common\widgets\MarkDown;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\Story $story */
/** @var common\models\Chapter[] $chapters */
Yii::$app->language = $story->language ?? Yii::$app->language;
$this->title = $story->name ?? 'Undefined story';
$this->params['breadcrumbs'][] = ['label' => 'Stories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$storyRoot = WebResourcesHelper::storyRootPath($story->id ?? 0);

$passageTypeLabels = [
    1 => 'Door',
    2 => 'Gate',
    3 => 'Trapdoor',
    4 => 'Archway',
    5 => 'Portcullis',
    6 => 'Secret passage',
    7 => 'Portal',
    8 => 'Window',
    9 => 'Hatch',
];

$opennessLabels = [
    0 => 'Open',
    1 => 'Ajar',
    2 => 'Closed',
    3 => 'Destroyed',
];
?>
<style>
    /* Print Optimization */
    @media print {
        .no-print, .main-nav, nav, footer, header, .offcanvas, .navbar, #mainNavContent, #sidebar {
            display: none !important;
        }
        .container {
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        body {
            background-color: white !important;
            color: black;
            font-size: 12pt;
        }
        article, h1, h2, h3, h4, h5, h6, p, div {
            color: black;
        }
        .chapter {
            break-before: page;
        }
    }

    /* Scrollspy table of contents */
    @media (min-width: 1200px) {
        .story-toc {
            position: fixed;
            top: 4.5rem;
            right: 1rem;
            bottom: 1rem;
            width: 17rem;
            overflow-y: auto;
            font-size: 0.8rem;
            z-index: 1020;
        }
        .story-view.container-fluid {
            padding-right: 18rem;
        }
    }
    .story-toc .nav-link {
        display: block;
        padding: 0.15rem 0.5rem;
        color: var(--bs-secondary-color);
        border-left: 2px solid transparent;
        border-radius: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .story-toc .nav-link:hover {
        color: var(--bs-body-color);
    }
    .story-toc .nav-link.active {
        color: var(--bs-primary);
        background-color: transparent;
        border-left-color: var(--bs-primary);
    }
    .chapter, .mission, .action-block {
        scroll-margin-top: 4.5rem;
    }
    html {
        scroll-behavior: smooth;
    }
    @media print {
        #story-toc {
            display: block !important;
            position: static;
            width: auto;
            max-height: none;
            overflow: visible;
            font-size: 10pt;
        }
        #story-toc .nav-link,
        #story-toc .nav-link.active {
            color: black;
            border-left-color: transparent;
        }
    }
</style>
<nav id="story-toc" class="story-toc d-none d-xl-block d-print-block" aria-label="<?= Yii::t('app', 'Table of contents') ?>">
    <div class="fw-bold mb-1 d-none d-print-block"><?= Yii::t('app', 'Table of contents') ?></div>
    <ul class="nav nav-pills flex-column">
        <?php foreach ($chapters as $chapter): ?>
            <li class="nav-item">
                <a class="nav-link" href="#chapter-<?= $chapter->id ?>">
                    <?= Yii::t('app', 'Chapter') ?> <?= $chapter->chapter_number ?> - <?= Html::encode($chapter->name) ?>
                </a>
                <?php if ($chapter->missions): ?>
                    <ul class="nav flex-column ms-3">
                        <?php foreach ($chapter->missions as $mission): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#mission-<?= $mission->id ?>"><?= Html::encode($mission->name) ?></a>
                                <?php if ($mission->actions): ?>
                                    <ul class="nav flex-column ms-3">
                                        <?php foreach ($mission->actions as $action): ?>
                                            <li class="nav-item">
                                                <a class="nav-link" href="#action-<?= $action->id ?>"><?= Html::encode($action->name) ?></a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<?php
$js = <<<'JS'
const toc = document.getElementById('story-toc');
if (toc) {
    if (window.bootstrap) {
        new bootstrap.ScrollSpy(document.body, {target: '#story-toc', rootMargin: '0px 0px -40%'});
    }
    toc.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.querySelector(link.hash);
            if (!target) {
                return;
            }
            event.preventDefault();
            const scroller = document.scrollingElement || document.documentElement;
            const top = target.getBoundingClientRect().top + scroller.scrollTop - 72;
            scroller.scrollTo({top: Math.max(top, 0), behavior: 'smooth'});
            history.replaceState(null, '', link.hash);
        });
    });
}
JS;
$this->registerJs($js);
?>
<div class="story-view container-fluid py-4">
    <?=
    $this->renderFile('@app/views/story/snippets/print-story.php', [
        'story' => $story,
        'storyRoot' => $storyRoot,
    ])
    ?>

    <?php foreach ($chapters as $chapter): ?>
        <section class="chapter mb-5" id="chapter-<?= $chapter->id ?>">
            <h2><?= Yii::t('app', 'Chapter') ?> <?= $chapter->chapter_number ?> - <?= Html::encode($chapter->name) ?>
                <a class="no-print fs-5 align-middle ms-2" href="<?= Url::to(['chapter/update', 'id' => $chapter->id]) ?>" title="<?= Yii::t('app', 'Edit') ?>"><i class="bi bi-pencil"></i></a>
            </h2>
            <?php if ($chapter->image): ?>
                <div class="mb-2">
                    <img src="<?= $storyRoot ?>/img/<?= $chapter->image ?>" class="img-fluid object-fit-cover rounded" alt="<?= $chapter->name ?>" style="max-height:150px;">
                </div>
            <?php endif; ?>
            <?= MarkDown::widget(['content' => $chapter->description ?? 'Unknown']) ?>

            <?php foreach ($chapter->missions as $mission): ?>
                <article class="mission mb-4" id="mission-<?= $mission->id ?>">
                    <h3><?= Yii::t('app', 'Mission') ?>: <?= Html::encode($mission->name) ?>
                        <a class="no-print fs-6 align-middle ms-2" href="<?= Url::to(['mission/update', 'id' => $mission->id]) ?>" title="<?= Yii::t('app', 'Edit') ?>"><i class="bi bi-pencil"></i></a>
                    </h3>
                    <?php if ($mission->image): ?>
                        <div class="mb-2">
                            <img src="<?= $storyRoot ?>/img/<?= $mission->image ?>" class="img-fluid object-fit-cover rounded" alt="<?= $mission->name ?>" style="max-height:150px;">
                        </div>
                    <?php endif; ?>
                    <?= MarkDown::widget(['content' => $mission->description ?? 'Unknown']) ?>

                    <!-- Decor, Traps and Passages -->
                    <?php if ($mission->decors): ?>
                        <h4><?= Yii::t('app', 'Decor') ?></h4>
                        <?php foreach ($mission->decors as $decor): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($decor->name) ?></h5>
                                <?php if ($decor->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $decor->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $decor->description ?? 'Unknown']) ?>

                                <!-- Traps -->
                                <?php if ($decor->traps): ?>
                                    <h6><?= Yii::t('app', 'Traps') ?></h6>
                                    <ul>
                                        <?php foreach ($decor->traps as $trap): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode($trap->name) ?></span>
                                                <?= Yii::t('app', 'Damage') ?>: <?= $trap->damage ?> <?= Html::encode($trap->damageType->name ?? Yii::t('app', 'Unknown')) ?>
                                                <?= Yii::t('app', 'Found Chance') ?>: <?= $trap->found ?>%
                                                <?= Yii::t('app', 'Team Trap') ?>:
                                                <?= $trap->is_team_trap ? Yii::t('app', 'Yes') : Yii::t('app', 'No') ?>
                                            </li>
                                            <li>
                                                <?php if ($trap->description): ?>
                                                    <?= MarkDown::widget(['content' => $trap->description ?? 'Unknown']) ?>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <!-- Passages -->
                                <?php if ($decor->passages): ?>
                                    <h6><?= Yii::t('app', 'Passages') ?></h6>
                                    <ul>
                                        <?php foreach ($decor->passages as $passage): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode($passage->name) ?></span>
                                                (<?= Yii::t('app', $passageTypeLabels[$passage->passage_type] ?? 'Unknown') ?>)
                                                <?= Yii::t('app', 'Openness') ?>: <?= Yii::t('app', $opennessLabels[$passage->openness] ?? 'Unknown') ?>
                                                - <?= $passage->is_locked ? Yii::t('app', 'Locked') : Yii::t('app', 'Unlocked') ?>
                                                <?php if ($passage->decorTo): ?>
                                                    <span class="fw-bold"><?= Yii::t('app', 'Leads to') ?>:</span> <?= Html::encode($passage->decorTo->name) ?>
                                                <?php endif; ?>
                                                <?php if ($passage->description): ?>
                                                    <?= MarkDown::widget(['content' => $passage->description]) ?>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- NPCs -->
                    <?php if ($mission->npcs): ?>
                        <h4><?= Yii::t('app', 'NPCs') ?></h4>
                        <?php foreach ($mission->npcs as $npc): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($npc->name) ?></h5>
                                <?php if ($npc->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $npc->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $npc->description ?? 'Unknown']) ?>
                                <ul>
                                    <li><span class="fw-bold"><?= Yii::t('app', 'Type') ?>:</span> <?= Html::encode($npc->npcType->name ?? Yii::t('app', 'Commoner')) ?>
                                        <?php if (!empty($npc->npcType->description)): ?>
                                            <div class="ms-3 small"><?= MarkDown::widget(['content' => $npc->npcType->description ?? 'Unknown']) ?></div>
                                        <?php endif; ?>
                                    </li>
                                    <li><span class="fw-bold"><?= Yii::t('app', 'Language') ?>:</span> <?= Html::encode($npc->language->name ?? Yii::t('app', 'Common')) ?></li>
                                </ul>
                                <?php $npcDialogs = []; ?>
                                <?php foreach ($npc->dialogs as $npcDialog): ?>
                                    <?php $npcDialogs[$npcDialog->id] = $npcDialog; ?>
                                <?php endforeach; ?>
                                <?php if (isset($npcDialogs[$npc->first_dialog_id])): ?>
                                    <h6><?= Yii::t('app', 'Dialog') ?></h6>
                                    <div class="dialog-tree">
                                        <?= $this->renderFile('@app/views/story/snippets/print-dialog-tree.php', ['dialog' => $npcDialogs[$npc->first_dialog_id], 'dialogIndex' => $npcDialogs]) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Monsters -->
                    <?php if ($mission->monsters): ?>
                        <h4><?= Yii::t('app', 'Monsters') ?></h4>
                        <?php foreach ($mission->monsters as $monster): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($monster->name) ?></h5>
                                <?php if ($monster->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $monster->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $monster->description ?? 'Unknown']) ?>
                                <p>
                                    <?= Yii::t('app', 'Found Chance') ?>: <?= $monster->found ?>% |
                                    <?= Yii::t('app', 'Identified Chance') ?>: <?= $monster->identified ?>%
                                </p>
                                <?php $creature = $monster->creature; ?>
                                <p><span class="fw-bold"><?= Yii::t('app', 'Creature') ?>:</span> <?= Html::encode($creature->name) ?> (CR <?= $creature->cr ?>)</p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Actions -->
                    <?php if ($mission->actions): ?>
                        <h4><?= Yii::t('app', 'Actions') ?></h4>
                        <?php foreach ($mission->actions as $action): ?>
                            <hr />
                            <div class="mb-3 action-block" id="action-<?= $action->id ?>">
                                <h5><?= Html::encode($action->name) ?>
                                    <a class="no-print fs-6 align-middle ms-2" href="<?= Url::to(['mission/edit-detail', 'jsonParams' => Json::encode(['id' => $action->id]), 'type' => 'Action']) ?>" title="<?= Yii::t('app', 'Edit') ?>"><i class="bi bi-pencil"></i></a>
                                </h5>
                                <?= MarkDown::widget(['content' => $action->description ?? 'Unknown']) ?>
                                <ul class="list-unstyled">
                                    <li><span class="fw-bold"><?= Yii::t('app', 'Action Type') ?>:</span>
                                        <?= Html::encode($action->actionType->name ?? 'N/A') ?>
                                        <?php if (!empty($action->actionType->description)): ?>
                                            <div class="ms-3 small"><?= MarkDown::widget(['content' => $action->actionType->description ?? 'Unknown']) ?></div>
                                        <?php endif; ?>
                                    </li>
                                    <li><span class="fw-bold"><?= Yii::t('app', 'DC') ?>:</span> <?= $action->dc ?>
                                        <?php if ($action->partial_dc): ?> (<?= Yii::t('app', 'Partial DC') ?>: <?= $action->partial_dc ?>)<?php endif; ?></li>
                                    <li><span class="fw-bold"><?= Yii::t('app', 'Free action') ?>:</span> <?= $action->is_free ? Yii::t('app', 'Yes') : Yii::t('app', 'No') ?></li>
                                    <?php
                                    // Show related elements
                                    if ($action->passage_id) {
                                        echo '<li>' . Yii::t('app', 'Passage') . ': ' . Html::encode($action->passage->name ?? Yii::t('app', 'Unknown')) . '</li>';
                                    }
                                    if ($action->decor_id) {
                                        echo '<li>' . Yii::t('app', 'Decor') . ': ' . Html::encode($action->decor->name ?? Yii::t('app', 'Unknown')) . '</li>';
                                    }
                                    if ($action->npc_id) {
                                        echo '<li>' . Yii::t('app', 'NPC') . ': ' . Html::encode($action->npc->name ?? Yii::t('app', 'Unknown')) . '</li>';
                                        if ($action->npc?->first_dialog_id) {
                                            echo '<h6>' . Yii::t('app', 'Dialog') . '</h6><div class="dialog-tree">';
                                            echo $this->renderFile('@app/views/mission/snippets/dialog-tree.php', ['dialog' => $action->npc->firstDialog]);
                                            echo '</div>';
                                        }
                                    }
                                    if ($action->reply_id) {
                                        echo '<li>' . Yii::t('app', 'First reply') . ': ' . Html::encode($action->reply->text ?? Yii::t('app', 'Unknown')) . '</li>';
                                    }
                                    if ($action->trap_id) {
                                        echo '<li>' . Yii::t('app', 'Trap') . ': ' . Html::encode($action->trap->name ?? Yii::t('app', 'Unknown')) . '</li>';
                                    }
                                    if ($action->required_item_id) {
                                        echo '<li>' . Yii::t('app', 'Required Item') . ': ' . Html::encode($action->requiredItem->name ?? Yii::t('app', 'Unknown')) . '</li>';
                                    }
                                    // Skills via action_type_skill
                                    $skills = $action->actionType->skills ?? [];
                                    if ($skills) {
                                        echo '<li>' . Yii::t('app', 'Skills') . ': ' . implode(', ', array_map(function ($s) {
                                                    return $s->name;
                                                }, $skills)) . '</li>';
                                    }
                                    ?>
                                </ul>

                                <!-- Outcomes -->
                                <?php if ($action->outcomes): ?>
                                    <h6><?= Yii::t('app', 'Outcomes') ?></h6>
                                    <?=
                                    $this->renderFile('@app/views/story/snippets/print-outcomes.php', [
                                        'outcomes' => $action->outcomes,
                                    ])
                                    ?>
                                <?php endif; ?>

                                <!-- Triggers -->
                                <?php if ($action->triggers): ?>
                                    <h6><?= Yii::t('app', 'Triggers') ?></h6>
                                    <ul>
                                        <?php foreach ($action->triggers as $trigger): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode(AppStatus::from($trigger->status)->getLabel()) ?></span>
                                                &rarr; <?= Html::encode($trigger->nextAction->name ?? Yii::t('app', 'Unknown')) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>
</div>
