<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'PARAMETERS' => [
        'ADD_LAST_TITLE' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_BREADCRUMBS_ADD_LAST_TITLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'ADD_LAST_URL' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_BREADCRUMBS_ADD_LAST_URL'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
    ],
];
