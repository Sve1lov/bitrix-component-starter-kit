<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'PARAMETERS' => [
        'EMAIL_TO' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_AJAX_FEEDBACK_EMAIL_TO'),
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'POLICY_URL' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('DEMO_AJAX_FEEDBACK_POLICY_URL'),
            'TYPE' => 'STRING',
            'DEFAULT' => '/privacy/',
        ],
    ],
];
