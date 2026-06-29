<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$arResult['LAST_ITEM'] = !empty($arResult['ITEMS']) ? end($arResult['ITEMS']) : null;
