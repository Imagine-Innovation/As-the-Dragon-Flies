<?php

use common\components\AccessRightsManager;
use common\models\Player;
use common\models\User;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\model $model */
/** @var string $controller */
/** @var array $actions */
/** @var bool $isOwner */
$usesUuid = $model instanceof User || $model instanceof Player;
$routeParam = $usesUuid ? 'uuid' : 'id';
$routeValue = $usesUuid ? $model->uuid : $model->id;
?>
<div class="btn-group">
    <?php foreach ($actions as $action): ?>

        <?php if (AccessRightsManager::isActionButtonAllowed($action, $controller, $isOwner, 'table')): ?>

            <?php

            if ($action['mode'] === 'POST'):
                $formId = "{$action['action']}-form-{$model->id}";
                ?>
                <a href="#" role="button" class="btn btn-theme"
                   data-bs-toggle="tooltip" title="<?= $action['tooltip'] ?>" data-placement="bottom"
                   onclick="$('#<?= $formId ?>').submit();">
                    <i class="bi bi-<?= $action['icon'] ?>"></i>
                    <form action="<?=
                    Url::toRoute([$action['controller'] . '/' . $action['action'], $routeParam => $routeValue])
                ?>" id="<?= $formId ?>" method="post">
                        <input type="hidden"
                               name="<?= Yii::$app->request->csrfParam ?>"
                               value="<?= Yii::$app->request->csrfToken ?>">
                    </form>
                </a>

            <?php else: ?>
                <a href="<?= Url::toRoute([$action['controller'] . '/' . $action['action'], $routeParam => $routeValue]) ?>" role="button" class="btn btn-theme"
                   data-bs-toggle="tooltip" title="<?= $action['tooltip'] ?>" data-placement="bottom">
                    <i class="bi bi-<?= $action['icon'] ?>"></i>
                </a>
            <?php endif; ?>
        <?php endif; ?>

    <?php endforeach; ?>
</div>
