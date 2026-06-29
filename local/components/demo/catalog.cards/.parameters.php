<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'PARAMETERS' => [
        'IBLOCK_ID' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_CATALOG_CARDS_IBLOCK_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'SECTION_ID' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_CATALOG_CARDS_SECTION_ID'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'ELEMENT_COUNT' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_CATALOG_CARDS_ELEMENT_COUNT'),
            'TYPE' => 'STRING',
            'DEFAULT' => '6',
        ],
    ],
];
