<?php
use yii\filters\Cors;

return [
    'components' => [
        'request' => [
            'parsers' => ['application/json' => 'yii\\web\\JsonParser'],
        ],
    ],
    'as cors' => [
        'class' => Cors::class,
        'cors' => [
            'Origin' => ['*'],
            'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
            'Access-Control-Allow-Credentials' => true,
            'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type'],
        ],
    ],
];

