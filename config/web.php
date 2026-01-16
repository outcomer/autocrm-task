<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'T1xynGoOZH4iq5d5fK3a2FEv4VNvS472',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'class' => 'app\components\ApiErrorHandler',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                // Application errors
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'logFile' => '@runtime/logs/app.log',
                    'maxFileSize' => 10240, // 10MB
                    'maxLogFiles' => 5,
                ],
                // Loan validation logs
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['warning', 'info'],
                    'categories' => ['loan.validation'],
                    'logFile' => '@runtime/logs/loan-validation.log',
                    'maxFileSize' => 10240,
                    'maxLogFiles' => 5,
                ],
                // Loan business logic logs
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['info'],
                    'categories' => ['loan.business'],
                    'logFile' => '@runtime/logs/loan-business.log',
                    'maxFileSize' => 10240,
                    'maxLogFiles' => 5,
                ],
                // Loan processor logs
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                    'categories' => ['loan.processor'],
                    'logFile' => '@runtime/logs/loan-processor.log',
                    'maxFileSize' => 10240,
                    'maxLogFiles' => 5,
                ],
                // Loan requests logs
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['info'],
                    'categories' => ['loan.requests'],
                    'logFile' => '@runtime/logs/loan-requests.log',
                    'maxFileSize' => 10240,
                    'maxLogFiles' => 5,
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // API endpoints
                ['class' => 'yii\rest\UrlRule', 'controller' => ['requests'], 'extraPatterns' => ['POST create' => 'create']],
                ['class' => 'yii\rest\UrlRule', 'controller' => ['processor']],
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
