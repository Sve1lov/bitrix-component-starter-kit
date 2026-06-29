<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'PARAMETERS' => [
        'BASKET_URL' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_BASKET_COUNTER_BASKET_URL'),
            'TYPE' => 'STRING',
            'DEFAULT' => '/personal/cart/',
        ],
    ],
];
