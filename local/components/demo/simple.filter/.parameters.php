<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'PARAMETERS' => [
        'FILTER_NAME' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_SIMPLE_FILTER_FILTER_NAME'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'arrFilter',
        ],
        'PRICE_FIELD' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_SIMPLE_FILTER_PRICE_FIELD'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'PROPERTY_PRICE',
        ],
        'FLAG_FIELD' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_SIMPLE_FILTER_FLAG_FIELD'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'PROPERTY_AVAILABLE',
        ],
    ],
];
