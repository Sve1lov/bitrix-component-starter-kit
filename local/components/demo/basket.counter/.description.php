<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('DEMO_BASKET_COUNTER_NAME'),
    'DESCRIPTION' => Loc::getMessage('DEMO_BASKET_COUNTER_DESCRIPTION'),
    'PATH' => [
        'ID' => 'demo',
        'NAME' => Loc::getMessage('DEMO_COMPONENTS_SECTION'),
    ],
];
