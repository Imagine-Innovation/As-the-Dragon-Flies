<?php
declare(strict_types=1);

use common\components\AccessRightsManager;
use common\components\ContextManager;

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php',
        require __DIR__ . '/../../common/config/params-local.php',
        require __DIR__ . '/params.php',
        require __DIR__ . '/params-local.php',
);

$assetManager = [
    'appendTimestamp' => true,
    'bundles' => [
        'yii\\bootstrap5\\BootstrapAsset' => [
            'sourcePath' => null, // do not publish the bundle from default path
            'css' => [
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/css/bootstrap.min.css',
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css',
            ],
            'js' => [
                'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/js/bootstrap.min.js',
            ],
        // Optional: Add integrity and crossorigin attributes if needed
        // 'cssOptions' => [
        //     'integrity' => 'sha512-ZuV2yPmu5OcwTgfUHURSM2QYEMPA9UIPpMr/U9gJEdRB+1VcCJaUc/GJrO9WwZVNR3JB7mgzkRtRwor+BcaPAA==',
        //     'crossorigin' => 'anonymous',
        // ],
        ],
        'yii\\web\\JqueryAsset' => [
            'sourcePath' => null, // do not publish the bundle from default path
            'js' => [
                // JQuery 4.0 is not compatible with yii.validation.js
                'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.8.0/jquery.min.js',
            ],
        // Optional: Add integrity and crossorigin attributes if needed
        // 'jsOptions' => [
        //     'integrity' => 'sha512-Vj+43uBV94+GKe8IqFvfT2x/Vd2O0yvHHQYZ+ytfZi4vKhFv/t8kbcNHyFB+wOe0dL2Ka789NQQGINeVsFqlLw==',
        //     'crossorigin' => 'anonymous',
        // ],
        ],
    ],
];

return [
    'id' => AccessRightsManager::APP_FRONTEND,
    'name' => 'As the Dragon Flies',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'common\components\LanguageSelector'],
    'language' => 'en',
    'sourceLanguage' => 'en',
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
            'on afterLogin' => function ($event) {
                ContextManager::initContext($event->identity);
            },
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                    'logFile' => '@runtime/logs/app.log',
                ],
            // You can add a DbTarget to log to database
            // or other targets as needed
            ],
        ],
        'errorHandler' => [
            'class' => 'yii\web\ErrorHandler',
            'errorAction' => 'site/error',
        ],
        'assetManager' => $assetManager,
    /*
     * 'urlManager' => [
     * 'enablePrettyUrl' => true,
     * 'showScriptName' => false,
     * 'rules' => [
     * '<controller:\w+>' => '<controller>',
     * '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
     * '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>/<id>',
     * ],
     * ],
     *
     */
    ],
    'params' => $params,
];
