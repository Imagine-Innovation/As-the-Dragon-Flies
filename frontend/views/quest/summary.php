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
?>
<style>
    .quest-summary .cover {
        min-height: 580px;
        padding: clamp(2rem, 7vw, 5rem);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        background-position: center;
        background-size: cover;
        border-bottom: 3px solid var(--bs-warning);
        font-family: Berenika, sans-serif;
    }
    .quest-summary .cover h1 {
        max-width: 800px;
        font: normal clamp(2.6rem, 6vw, 3.5rem)/1.08 Berenika, sans-serif;
        color: goldenrod;
        text-shadow: 0 3px 18px var(--black);
    }
    .quest-summary .cover p {
        color: var(--light-75);
        text-shadow: 0 2px 10px var(--black);
    }
    .quest-summary .body {
        background: var(--dark-25);
        padding: clamp(1.25rem, 5vw, 4.5rem);
        font-family: Berenika, sans-serif;
    }
    .quest-summary .body > .heading {
        clear: both;
        color: goldenrod;
        padding: 4rem 0 1.5rem;
        margin: 1rem 0 2rem;
        border-bottom: 1px solid var(--yellow-50);
    }
    .quest-summary .body > .heading.mission {
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        padding-top: 2.5rem;
    }
    .quest-summary .body p {
        line-height: 1.85;
    }
    .quest-summary .round {
        display: flow-root;
        position: relative;
        margin: 2rem 0;
        padding: 2rem clamp(1rem, 3vw, 2.25rem);
        border: 1px solid darkgoldenrod;
        background: var(--dark-25);
        box-shadow: 0 12px 30px var(--light-05);
    }
    .quest-summary .round::before {
        content: attr(data-sequence);
        position: absolute;
        top: -15px;
        left: 22px;
        width: 31px;
        height: 31px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: goldenrod;
        color: var(--dark);
        font: bold .8rem sans-serif;
        border: 3px solid var(--dark);
    }
    .quest-summary .art {
        width: min(43%, 320px);
        aspect-ratio: 1;
        object-fit: cover;
        float: right;
        margin: .5rem 0 1.5rem 1.5rem;
        border: 1px solid darkgoldenrod;
        box-shadow: 0 9px 25px var(--light-05);
    }
    .quest-summary .round:nth-of-type(even) .art {
        float: left;
        margin: .5rem 1.5rem 1.5rem 0;
    }
    .quest-summary .outcome {
        border-left: 3px solid darkgoldenrod;
        padding: .75rem 1rem;
        margin: 1rem 0;
        background: var(--dark-75);
    }
    .quest-summary .result {
        border-left: 4px solid var(--green);
        background: var(--green-25);
        padding: .75rem 1rem;
    }
    @media (max-width: 767.98px) {
        .quest-summary .cover {
            min-height: 430px;
        }
        .quest-summary .art,
        .quest-summary .round:nth-of-type(even) .art {
            float: none;
            display: block;
            width: 100%;
            max-width: 512px;
            margin: 1rem auto 1.5rem;
        }
    }
    @media print {
        .navbar, nav, .breadcrumb, footer, .no-print {
            display: none !important;
        }
        .quest-summary .cover {
            min-height: 250px;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
        .quest-summary .body {
            background: var(--white) !important;
            color: var(--gray-2) !important;
        }
        .quest-summary .body p, .quest-summary .body .text-muted {
            color: var(--gray-2) !important;
        }
        .quest-summary .round {
            break-inside: avoid;
            box-shadow: none;
            background: var(--white) !important;
        }
        .quest-summary .heading {
            color: var(--gray-2) !important;
        }
    }
</style>
<div class="quest-summary container-fluid px-0 px-lg-3">
    <container id="questHistory" class="row mx-auto">
        <section id="questLogs" class="col-12 col-xl-8">
            <header class="cover"<?php if ($storyImage): ?> style="background-image: linear-gradient(var(--dark-10), var(--dark-10)), url('<?= Html::encode($imageUrl($storyImage)) ?>');"<?php endif; ?>>
                <h1><?= Html::encode($quest->name) ?></h1>
                <div class="lead"><?= MarkDown::widget(['content' => $quest->description ?? '']) ?></div>
            </header>

            <div id="questLogs" class="body">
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
                        <h2 class="heading"><?= Html::encode("{$chapterNumber} {$chapterName}") ?></h2>
                        <?php if ($chapter?->image): ?>
                            <?=
                            Html::img($imageUrl($chapter->image), [
                                'class' => 'art', 'alt' => $chapterName, 'loading' => 'lazy',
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
                        <h3 class="heading mission"><?= Html::encode("{$chapterNumber}.{$missionNumber} {$missionName}") ?></h3>
                        <?php if ($mission?->image): ?>
                            <?=
                            Html::img($imageUrl($mission->image), [
                                'class' => 'art', 'alt' => $missionName, 'loading' => 'lazy',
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
                    <article class="round" data-sequence="<?= (int) ($index + 1) ?>">
                        <span class="badge rounded-pill bg-warning text-dark mb-3"><?= Html::encode($actionName) ?></span>
                        <div class="text-muted"><?= MarkDown::widget(['content' => $log->action_description ?? '']) ?></div>

                        <?php if ($log->result !== null): ?>
                            <p class="result"><i class="bi dnd-d20" aria-hidden="true"></i> <?= Html::encode((string) $log->result) ?></p>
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
                            <section class="outcome clearfix">
                                <?php if ($showImage): ?>
                                    <?=
                                    Html::img($imageUrl($outcomeImage), [
                                        'class' => 'art',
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
