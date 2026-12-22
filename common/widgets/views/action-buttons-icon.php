<?php

use common\components\AccessRightsManager;
use common\models\Player;
use common\models\User;
use common\widgets\Button;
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
<div class="actions">
    <?php

    foreach ($actions as $action) {
        if (AccessRightsManager::isActionButtonAllowed($action, $controller, $isOwner, 'view')) {
            if ($action['mode'] === 'POST') {
                echo
                    Button::widget([
                        'mode' => 'icon',
                        'id' => "actionButton-{$action['controller']}-{$action['action']}-{$model->id}",
                        'icon' => "bi bi-{$action['icon']}",
                        'tooltip' => $action['tooltip'],
                    ])
                ;
            } else {
                echo
                    Button::widget([
                        'mode' => 'icon',
                        'url' => Url::toRoute([$action['controller'] . '/' . $action['action'], $routeParam => $routeValue]),
                        'icon' => "bi bi-{$action['icon']}",
                        'tooltip' => $action['tooltip'],
                    ])
                ;
            }
        }
    }
    ?>
</div>
