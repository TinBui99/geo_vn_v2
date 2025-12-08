<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'provinceApiClient' => [
            'class' => 'common\components\ProvinceApiClient',
        ],
        'wardApiClient' => [
            'class' => 'common\components\WardApiClient',
        ],
    ],
];
