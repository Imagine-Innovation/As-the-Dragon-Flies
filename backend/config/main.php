<?php

use common\components\AccessRightsManager;

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php',
        require __DIR__ . '/../../common/config/params-local.php',
        require __DIR__ . '/params.php',
        require __DIR__ . '/params-local.php'
);

return [
    //'id' => 'app-backend',
    'id' => AccessRightsManager::APP_BACKEND,
    'name' => 'Admin Panel',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'backend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                    'logFile' => '@runtime/logs/app.log',
                ],
            ],
        ],
        'errorHandler' => [
            'class' => 'yii\web\ErrorHandler',
            'errorAction' => 'site/error',
        ],
        'assetManager' => [
            'bundles' => [
                'yii\\bootstrap5\\BootstrapAsset' => [
                    'sourcePath' => null, // do not publish the bundle from default path
                    'css' => [
                        'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/css/bootstrap.min.css',
                        'https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.2/font/bootstrap-icons.css',
                        'https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/css/select2.min.css',
                    ],
                    'js' => [
                        'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.9/js/bootstrap.bundle.min.js',
                        'https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/js/select2.min.js',
                    ],
                // Optional: Add integrity and crossorigin attributes if needed
                // 'cssOptions' => [
                //    'integrity' => 'sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN',
                //    'crossorigin' => 'anonymous',
                // ],
                // 'jsOptions' => [
                //    'integrity' => 'sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL',
                //    'crossorigin' => 'anonymous',
                // ],
                ],
                'yii\\web\\JqueryAsset' => [
                    'sourcePath' => null, // do not publish the bundle from default path
                    'js' => [
                        // JQuery 4.0 is not compatible with yii.validation.js
                        //'https://cdn.jsdelivr.net/npm/jquery@4.0.0/dist/jquery.min.js',
                        'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.8.0/jquery.min.js',
                    ],
                // Optional: Add integrity and crossorigin attributes if needed
                // 'jsOptions' => [
                //     'integrity' => 'sha512-Vj+43uBV94+GKe8IqFvfT2x/Vd2O0yvHHQYZ+ytfZi4vKhFv/t8kbcNHyFB+wOe0dL2Ka789NQQGINeVsFqlLw==',
                //     'crossorigin' => 'anonymous',
                // ],
                ],
            ],
        ],
    /*
      'urlManager' => [
      'enablePrettyUrl' => true,
      'showScriptName' => false,
      'rules' => [
      ],
      ],
     */
    ],
    'params' => $params,
];
