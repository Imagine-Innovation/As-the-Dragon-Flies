<?php

use common\components\AppStatus;
use common\helpers\DateTimeHelper;
use common\helpers\WebResourcesHelper;
use common\widgets\Button;
use common\widgets\MarkDown;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Quest $quest */
/** @var common\models\QuestLog[] $logs */
$this->title = $quest->name;
$this->params['breadcrumbs'][] = ['label' => 'Quests', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$status = AppStatus::from($quest->status);
$storyRoot = rtrim(WebResourcesHelper::storyRootPath($quest->story_id), '/');
$storyImage = $quest->image ?: $quest->story?->image;
$imageUrl = static function ($filename) use ($storyRoot): ?string {
    if (empty($filename)) {
        return null;
    }
    // Filename is a story-owned asset, not an arbitrary URL.
    return $storyRoot . '/img/' . rawurlencode(basename((string) $filename));
};

$chapterName = '';
$missionName = '';
$chapterNumber = 0;
$missionNumber = 0;
$lastChapterId = null;
$lastMissionId = null;
$lastActionKey = null;
$shownOutcomeImages = [];

// Keep styles scoped to the chronicle. Bootstrap and dragon-lite.css remain the foundation.
$this->registerCss(<<<'CSS'
.quest-summary .chronicle-cover {
    min-height: 580px;
    padding: clamp(2rem, 7vw, 5rem);
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    background-color: #12191b;
    background-position: center;
    background-size: cover;
    border-bottom: 3px solid var(--bs-warning);
}
.quest-summary .chronicle-cover h1 {
    max-width: 800px;
    font: normal clamp(2.6rem, 6vw, 5.2rem)/1.08 Georgia, serif;
    color: #f8e5c1;
    text-shadow: 0 3px 18px #000;
}
.quest-summary .chronicle-cover p { max-width: 740px; color: #f4e9d9; text-shadow: 0 2px 10px #000; }
.quest-summary .chronicle-body { background: linear-gradient(90deg, #1b2325, #252d2f 50%, #1b2325); padding: clamp(1.25rem, 5vw, 4.5rem); }
.quest-summary .chronicle-body > .chronicle-heading {
    clear: both;
    text-align: center;
    font: normal clamp(1.8rem, 4vw, 3rem)/1.2 Georgia, serif;
    color: #e9c48b;
    padding: 4rem 0 1.5rem;
    margin: 1rem 0 2rem;
    border-bottom: 1px solid #806844;
}
.quest-summary .chronicle-body > .chronicle-heading.mission { font-size: clamp(1.5rem, 3vw, 2.25rem); padding-top: 2.5rem; }
.quest-summary .chronicle-body p { line-height: 1.85; }
.quest-summary .chronicle-body .text-muted { color: #c7bfb1 !important; }
.quest-summary .chronicle-round {
    display: flow-root;
    position: relative;
    margin: 2rem 0;
    padding: 2rem clamp(1rem, 3vw, 2.25rem);
    border: 1px solid #574c3d;
    background: linear-gradient(125deg, #293234, #20282a);
    box-shadow: 0 12px 30px #0003;
}
.quest-summary .chronicle-round:nth-of-type(even) { background: linear-gradient(125deg, #222b2d, #303637); }
.quest-summary .chronicle-round::before {
    content: attr(data-sequence);
    position: absolute;
    top: -15px;
    left: 22px;
    width: 31px;
    height: 31px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #b58c51;
    color: #171b1c;
    font: bold .8rem system-ui;
    border: 3px solid #202729;
}
.quest-summary .chronicle-art {
    width: min(43%, 320px);
    aspect-ratio: 1;
    object-fit: cover;
    float: right;
    margin: .5rem 0 1.5rem 1.5rem;
    border: 1px solid #a08454;
    box-shadow: 0 9px 25px #0006;
}
.quest-summary .chronicle-round:nth-of-type(even) .chronicle-art { float: left; margin: .5rem 1.5rem 1.5rem 0; }
.quest-summary .chronicle-outcome { border-left: 3px solid #a48351; padding: .75rem 1rem; margin: 1rem 0; background: #d4b0780a; }
.quest-summary .chronicle-result { border-left: 4px solid #86b597; background: #86b59712; padding: .75rem 1rem; }
.quest-summary .chronicle-body .scroll { background: #d5bd91; color: #352719; padding: 2rem; border: 6px double #987b50; }
.quest-summary .chronicle-body .scroll p { color: #352719 !important; }
@media (max-width: 767.98px) {
    .quest-summary .chronicle-cover { min-height: 430px; }
    .quest-summary .chronicle-art,
    .quest-summary .chronicle-round:nth-of-type(even) .chronicle-art {
        float: none;
        display: block;
        width: 100%;
        max-width: 512px;
        margin: 1rem auto 1.5rem;
    }
}
@media print {
    .navbar, nav, .breadcrumb, footer, .no-print { display: none !important; }
    .quest-summary .chronicle-cover { min-height: 250px; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
    .quest-summary .chronicle-body { background: #fff !important; color: #222 !important; }
    .quest-summary .chronicle-body p, .quest-summary .chronicle-body .text-muted { color: #222 !important; }
    .quest-summary .chronicle-round { break-inside: avoid; box-shadow: none; background: #fff !important; }
    .quest-summary .chronicle-heading { color: #53391d !important; }
}
CSS);
?>
<div class="quest-summary container-fluid px-0 px-lg-3">
    <container id="questHistory" class="row mx-auto">
        <section id="questLogs" class="col-12 col-xl-8">
            <header class="chronicle-cover"<?php if ($storyImage): ?> style="background-image: linear-gradient(90deg, rgba(7,16,18,.94), rgba(7,16,18,.65) 60%, rgba(7,16,18,.2)), url('<?= Html::encode($imageUrl($storyImage)) ?>');"<?php endif; ?>>
                <h1><?= Html::encode($quest->name) ?></h1>
                <div class="lead"><?= MarkDown::widget(['content' => $quest->description ?? '']) ?></div>
            </header>

            <div id="questLogs" class="chronicle-body">
                <?php foreach ($logs as $index => $log): ?>
                    <?php
                    $chapter = $log->chapterLog;
                    $mission = $log->missionLog;
                    $chapterId = (int) ($chapter?->chapter_id ?? 0);
                    $missionId = (int) ($mission?->mission_id ?? 0);
                    $newChapter = $chapterId !== $lastChapterId || ($chapter?->name ?? '') !== $chapterName;

                    if ($newChapter):
                        $lastChapterId = $chapterId;
                        $chapterName = $chapter?->name ?? '';
                        ++$chapterNumber;
                        $missionNumber = 0;
                        $lastMissionId = null;
                        $missionName = '';
                        ?>
                        <h2 class="chronicle-heading"><?= Html::encode("{$chapterNumber} {$chapterName}") ?></h2>
                        <?php if ($chapter?->image): ?>
                            <?=
                            Html::img($imageUrl($chapter->image), [
                                'class' => 'chronicle-art', 'alt' => $chapterName, 'loading' => 'lazy',
                                'width' => 320, 'height' => 320,
                            ])
                            ?>
                        <?php endif; ?>
                        <div class="clearfix text-muted"><?= MarkDown::widget(['content' => $chapter?->description ?? '']) ?></div>
                    <?php endif; ?>

                    <?php
                    if ($missionId !== $lastMissionId || ($mission?->name ?? '') !== $missionName):
                        $lastMissionId = $missionId;
                        $missionName = $mission?->name ?? '';
                        ++$missionNumber;
                        ?>
                        <h3 class="chronicle-heading mission"><?= Html::encode("{$chapterNumber}.{$missionNumber} {$missionName}") ?></h3>
                        <?php if ($mission?->image): ?>
                            <?=
                            Html::img($imageUrl($mission->image), [
                                'class' => 'chronicle-art', 'alt' => $missionName, 'loading' => 'lazy',
                                'width' => 320, 'height' => 320,
                            ])
                            ?>
                        <?php endif; ?>
                        <div class="clearfix text-muted"><?= MarkDown::widget(['content' => $mission?->description ?? '']) ?></div>
                    <?php endif; ?>

                    <?php
                    $actionName = "Round {$log->round} - {$log->action_name}";
                    $actionKey = $missionId . ':' . $log->action_name;
                    if ($actionKey !== $lastActionKey) {
                        $lastActionKey = $actionKey;
                        $shownOutcomeImages = [];
                    }
                    $results = json_decode($log->description ?? '[]');
                    $results = is_array($results) ? $results : [];
                    ?>
                    <article class="chronicle-round" data-sequence="<?= (int) ($index + 1) ?>">
                        <span class="badge rounded-pill bg-warning text-dark mb-3"><?= Html::encode($actionName) ?></span>
                        <div class="text-muted"><?= MarkDown::widget(['content' => $log->action_description ?? '']) ?></div>

                        <?php if ($log->result !== null): ?>
                            <p class="chronicle-result"><i class="bi dnd-d20" aria-hidden="true"></i> <?= Html::encode((string) $log->result) ?></p>
                        <?php endif; ?>

                        <?php foreach ($results as $result): ?>
                            <?php
                            if (!is_object($result) || trim((string) ($result->name ?? '')) === '') {
                                continue;
                            }
                            $outcomeImage = $result->image ?? null;
                            $showImage = $outcomeImage && !in_array($outcomeImage, $shownOutcomeImages, true);
                            if ($showImage) {
                                $shownOutcomeImages[] = $outcomeImage;
                            }
                            ?>
                            <section class="chronicle-outcome clearfix">
                                <?php if ($showImage): ?>
                                    <?=
                                    Html::img($imageUrl($outcomeImage), [
                                        'class' => 'chronicle-art',
                                        'alt' => (string) $result->name,
                                        'loading' => 'lazy',
                                        'width' => 320, 'height' => 320,
                                    ])
                                    ?>
                                <?php endif; ?>
                                <h4 class="h5 text-warning"><?= Html::encode((string) $result->name) ?></h4>
                                <div class="text-muted"><?= MarkDown::widget(['content' => $result->description ?? '']) ?></div>
                            </section>
                        <?php endforeach; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="questContext" class="col-12 col-xl-4 no-print">
            <div class="row">
                <div class="col-12 col-md-6 col-xl-12 col-3xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Participants</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($quest->allPlayers as $player): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= Html::encode($player->name ?? '') ?>
                                    <span class="badge bg-secondary"><?= Html::encode($player->class->name ?? 'Adventurer') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-12 col-3xl-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Quest Details</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Story:</strong> <?= Html::encode($quest->story->name) ?></p>
                            <p><strong>Status:</strong>
                                <span class="badge bg-<?= $quest->status === AppStatus::COMPLETED->value ? 'success' : 'danger' ?>">
                                    <?= Html::encode($status->getLabel()) ?>
                                </span>
                            </p>
                            <p><strong>Started at:</strong> <?= Yii::$app->formatter->asDatetime($quest->started_at) ?></p>
                            <p><strong>Completed at:</strong> <?= Yii::$app->formatter->asDatetime($quest->completed_at) ?></p>
                            <p><strong>Elapsed time:</strong> <?= DateTimeHelper::elapsedTime($quest->started_at ?? time(), $quest->completed_at) ?></p>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <?=
                        Button::widget([
                            'icon' => 'bi-printer',
                            'title' => 'Print',
                            'onclick' => 'window.print(); return false;',
                        ])
                        ?>
                        <?= Html::a('Back to Stories', ['story/index'], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </section>

    </container>
</div>
