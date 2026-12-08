<?php

use common\components\AppStatus;
use common\helpers\WebResourcesHelper;
use common\widgets\MarkDown;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\Story $story */
/** @var common\models\Chapter[] $chapters */
$this->title = $story->name ?? 'Undefined story';
$this->params['breadcrumbs'][] = ['label' => 'Stories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$storyRoot = WebResourcesHelper::storyRootPath($story->id ?? 0);

// Language labels (extend as needed)
$lang = $story->language ?? 'en';
$labels = [
    'en' => [
        'story' => 'Story',
        'classes' => 'Classes',
        'level_range' => 'Level Range',
        'players' => 'Players',
        'tags' => 'Tags',
        'chapter' => 'Chapter',
        'mission' => 'Mission',
        'npcs' => 'NPCs',
        'actions' => 'Actions',
        'decor' => 'Decor',
        'monsters' => 'Monsters',
        'traps' => 'Traps',
        'passages' => 'Passages',
        'hidden_items' => 'Hidden Items',
        'dialog' => 'Dialog',
        'player_reply' => 'Player reply',
        'outcome' => 'Outcome',
        'triggers' => 'Triggers',
        'status' => 'Status',
        'success' => 'Success',
        'partial' => 'Partial',
        'failure' => 'Failure',
        'any_status' => 'Any',
        'gained_xp' => 'XP Gained',
        'gained_gp' => 'GP Gained',
        'gained_item' => 'Item Gained',
        'hp_loss' => 'HP Loss',
        'dc' => 'DC',
        'partial_dc' => 'Partial DC',
        'required_item' => 'Required Item',
        'action_type' => 'Action Type',
        'skills' => 'Skills',
        'damage' => 'Damage',
        'found_chance' => 'Found Chance',
        'identified_chance' => 'Identified Chance',
        'is_team_trap' => 'Team Trap',
        'image' => 'Image',
        'audio' => 'Audio',
        'next_mission' => 'Next mission',
        'destination' => 'Leads to',
        'locked' => 'Locked',
        'unlocked' => 'Unlocked',
        'openness' => 'Openness',
        'unknown' => 'Unknown',
        'passage_types' => [
            1 => 'Door',
            2 => 'Gate',
            3 => 'Trapdoor',
            4 => 'Archway',
            5 => 'Portcullis',
            6 => 'Secret passage',
            7 => 'Portal',
            8 => 'Window',
            9 => 'Hatch',
        ],
        'openness_states' => [
            0 => 'Open',
            1 => 'Ajar',
            2 => 'Closed',
            3 => 'Destroyed',
        ],
    ],
    'fr' => [
        'story' => 'Histoire',
        'classes' => 'Classes',
        'level_range' => 'Niveaux',
        'players' => 'Joueurs',
        'tags' => 'Mots-clés',
        'chapter' => 'Chapitre',
        'mission' => 'Mission',
        'npcs' => 'Personnages non joueur',
        'actions' => 'Actions',
        'decor' => 'Décor',
        'monsters' => 'Monstres',
        'traps' => 'Pièges',
        'passages' => 'Passages',
        'hidden_items' => 'Objets cachés',
        'dialog' => 'Dialogue',
        'player_reply' => 'Réponse du joueur',
        'outcome' => 'Résultat',
        'triggers' => 'Déclencheurs',
        'status' => 'Statut',
        'success' => 'Succès',
        'partial' => 'Partiel',
        'failure' => 'Échec',
        'any_status' => 'Tout',
        'gained_xp' => 'XP gagné',
        'gained_gp' => 'PO gagnée(s)',
        'gained_item' => 'Objet gagné',
        'hp_loss' => 'PV perdu(s)',
        'dc' => 'DC',
        'partial_dc' => 'DD partiel',
        'required_item' => 'Objet requis',
        'action_type' => 'Type d\'action',
        'skills' => 'Compétences',
        'damage' => 'Dégâts',
        'found_chance' => 'Chance de découverte',
        'identified_chance' => 'Chance d\'identification',
        'is_team_trap' => 'Piège collectif',
        'image' => 'Image',
        'audio' => 'Audio',
        'next_mission' => 'Mission suivante',
        'destination' => 'Mène à',
        'locked' => 'Verrouillé',
        'unlocked' => 'Non verrouillé',
        'openness' => 'Ouverture',
        'unknown' => 'Inconnu',
        'passage_types' => [
            1 => 'Porte',
            2 => 'Grille',
            3 => 'Trappe',
            4 => 'Arcade',
            5 => 'Herse',
            6 => 'Passage secret',
            7 => 'Portail',
            8 => 'Fenêtre',
            9 => 'Trappe d\'accès',
        ],
        'openness_states' => [
            0 => 'Ouvert',
            1 => 'Entrouvert',
            2 => 'Fermé',
            3 => 'Détruit',
        ],
    ],
];

$t = match ($lang) {
    'fr' => $labels['fr'],
    default => $labels['en'],
};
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
</style>
<div class="story-view container-fluid py-4">
    <?=
    $this->renderFile('@app/views/story/snippets/print-story.php', [
        'story' => $story,
        'storyRoot' => $storyRoot,
        't' => $t,
    ])
    ?>

    <?php foreach ($chapters as $chapter): ?>
        <section class="chapter mb-5">
            <h2><?= $t['chapter'] ?> <?= $chapter->chapter_number ?> - <?= Html::encode($chapter->name) ?></h2>
            <?php if ($chapter->image): ?>
                <div class="mb-2">
                    <img src="<?= $storyRoot ?>/img/<?= $chapter->image ?>" class="img-fluid object-fit-cover rounded" alt="<?= $chapter->name ?>" style="max-height:150px;">
                </div>
            <?php endif; ?>
            <?= MarkDown::widget(['content' => $chapter->description ?? 'Unknown']) ?>

            <?php foreach ($chapter->missions as $mission): ?>
                <article class="mission mb-4">
                    <h3><?= $t['mission'] ?>: <?= Html::encode($mission->name) ?></h3>
                    <?php if ($mission->image): ?>
                        <div class="mb-2">
                            <img src="<?= $storyRoot ?>/img/<?= $mission->image ?>" class="img-fluid object-fit-cover rounded" alt="<?= $mission->name ?>" style="max-height:150px;">
                        </div>
                    <?php endif; ?>
                    <?= MarkDown::widget(['content' => $mission->description ?? 'Unknown']) ?>

                    <!-- Decor, Traps and Passages -->
                    <?php if ($mission->decors): ?>
                        <h4><?= $t['decor'] ?></h4>
                        <?php foreach ($mission->decors as $decor): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($decor->name) ?></h5>
                                <?php if ($decor->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $decor->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $decor->description ?? 'Unknown']) ?>

                                <!-- Traps -->
                                <?php if ($decor->traps): ?>
                                    <h6><?= $t['traps'] ?></h6>
                                    <ul>
                                        <?php foreach ($decor->traps as $trap): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode($trap->name) ?></span>
                                                <?= $t['damage'] ?>: <?= $trap->damage ?> <?= Html::encode($trap->damageType->name ?? $t['unknown']) ?>
                                                <?= $t['found_chance'] ?>: <?= $trap->found ?>%
                                                <?= $t['is_team_trap'] ?>:
                                                <?= $trap->is_team_trap ? 'Yes' : 'No' ?>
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
                                    <h6><?= $t['passages'] ?></h6>
                                    <ul>
                                        <?php foreach ($decor->passages as $passage): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode($passage->name) ?></span>
                                                (<?= $t['passage_types'][$passage->passage_type] ?? $t['unknown'] ?>)
                                                <?= $t['openness'] ?>: <?= $t['openness_states'][$passage->openness] ?? $t['unknown'] ?>
                                                - <?= $passage->is_locked ? $t['locked'] : $t['unlocked'] ?>
                                                <?php if ($passage->decorTo): ?>
                                                    <span class="fw-bold"><?= $t['destination'] ?>:</span> <?= Html::encode($passage->decorTo->name) ?>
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
                        <h4><?= $t['npcs'] ?></h4>
                        <?php foreach ($mission->npcs as $npc): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($npc->name) ?></h5>
                                <?php if ($npc->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $npc->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $npc->description ?? 'Unknown']) ?>
                                <ul>
                                    <li><span class="fw-bold">Type:</span> <?= Html::encode($npc->npcType->name ?? 'Commoner') ?>
                                        <?php if (!empty($npc->npcType->description)): ?>
                                            <div class="ms-3 small"><?= MarkDown::widget(['content' => $npc->npcType->description ?? 'Unknown']) ?></div>
                                        <?php endif; ?>
                                    </li>
                                    <li><span class="fw-bold">Language:</span> <?= Html::encode($npc->language->name ?? 'Common') ?></li>
                                </ul>
                                <?php if ($npc->firstDialog): ?>
                                    <h6><?= $t['dialog'] ?></h6>
                                    <div class="dialog-tree">
                                        <?= $this->renderFile('@app/views/mission/snippets/dialog-tree.php', ['dialog' => $npc->firstDialog]) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Monsters -->
                    <?php if ($mission->monsters): ?>
                        <h4><?= $t['monsters'] ?></h4>
                        <?php foreach ($mission->monsters as $monster): ?>
                            <div class="mb-3">
                                <h5><?= Html::encode($monster->name) ?></h5>
                                <?php if ($monster->image): ?>
                                    <?= Html::img(Url::to('@web/images/' . $monster->image), ['class' => 'img-thumbnail float-end', 'style' => 'max-width:100px;']) ?>
                                <?php endif; ?>
                                <?= MarkDown::widget(['content' => $monster->description ?? 'Unknown']) ?>
                                <p>
                                    <?= $t['found_chance'] ?>: <?= $monster->found ?>% |
                                    <?= $t['identified_chance'] ?>: <?= $monster->identified ?>%
                                </p>
                                <?php $creature = $monster->creature; ?>
                                <p><span class="fw-bold">Creature:</span> <?= Html::encode($creature->name) ?> (CR <?= $creature->cr ?>)</p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Actions -->
                    <?php if ($mission->actions): ?>
                        <h4><?= $t['actions'] ?></h4>
                        <?php foreach ($mission->actions as $action): ?>
                            <hr />
                            <div class="mb-3">
                                <h5><?= Html::encode($action->name) ?></h5>
                                <?= MarkDown::widget(['content' => $action->description ?? 'Unknown']) ?>
                                <ul class="list-unstyled">
                                    <li><span class="fw-bold"><?= $t['action_type'] ?>:</span>
                                        <?= Html::encode($action->actionType->name ?? 'N/A') ?>
                                        <?php if (!empty($action->actionType->description)): ?>
                                            <div class="ms-3 small"><?= MarkDown::widget(['content' => $action->actionType->description ?? 'Unknown']) ?></div>
                                        <?php endif; ?>
                                    </li>
                                    <li><span class="fw-bold"><?= $t['dc'] ?>:</span> <?= $action->dc ?>
                                        <?php if ($action->partial_dc): ?> (<?= $t['partial_dc'] ?>: <?= $action->partial_dc ?>)<?php endif; ?></li>
                                    <li><span class="fw-bold">Free action:</span> <?= $action->is_free ? 'Yes' : 'No' ?></li>
                                    <?php
                                    // Show related elements
                                    if ($action->passage_id) {
                                        echo '<li>Passage: ' . Html::encode($action->passage->name ?? $t['unknown']) . '</li>';
                                    }
                                    if ($action->decor_id) {
                                        echo '<li>Decor: ' . Html::encode($action->decor->name ?? $t['unknown']) . '</li>';
                                    }
                                    if ($action->npc_id) {
                                        echo '<li>NPC: ' . Html::encode($action->npc->name ?? $t['unknown']) . '</li>';
                                        if ($action->npc?->first_dialog_id) {
                                            echo "<h6>{$t['dialog']}</h6><div class=\"dialog-tree\">";
                                            echo $this->renderFile('@app/views/mission/snippets/dialog-tree.php', ['dialog' => $action->npc->firstDialog]);
                                            echo "</div>";
                                        }
                                    }
                                    if ($action->reply_id) {
                                        echo '<li>First reply: ' . Html::encode($action->reply->text ?? $t['unknown']) . '</li>';
                                    }
                                    if ($action->trap_id) {
                                        echo '<li>Trap: ' . Html::encode($action->trap->name ?? $t['unknown']) . '</li>';
                                    }
                                    if ($action->required_item_id) {
                                        echo '<li>' . $t['required_item'] . ': ' . Html::encode($action->requiredItem->name ?? $t['unknown']) . '</li>';
                                    }
                                    // Skills via action_type_skill
                                    $skills = $action->actionType->skills ?? [];
                                    if ($skills) {
                                        echo '<li>' . $t['skills'] . ': ' . implode(', ', array_map(function ($s) {
                                                    return $s->name;
                                                }, $skills)) . '</li>';
                                    }
                                    ?>
                                </ul>

                                <!-- Outcomes -->
                                <?php if ($action->outcomes): ?>
                                    <h6><?= $t['outcome'] ?>s</h6>
                                    <?=
                                    $this->renderFile('@app/views/story/snippets/print-outcomes.php', [
                                        'outcomes' => $action->outcomes,
                                        't' => $t,
                                    ])
                                    ?>
                                <?php endif; ?>

                                <!-- Triggers -->
                                <?php if ($action->triggers): ?>
                                    <h6><?= $t['triggers'] ?></h6>
                                    <ul>
                                        <?php foreach ($action->triggers as $trigger): ?>
                                            <li>
                                                <span class="fw-bold"><?= Html::encode(AppStatus::from($trigger->status)->getLabel()) ?></span>
                                                &rarr; <?= Html::encode($trigger->nextAction->name ?? $t['unknown']) ?>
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
