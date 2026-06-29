<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>
<form class="demo-simple-filter" method="get">
    <label>
        <?=Loc::getMessage('DEMO_SIMPLE_FILTER_QUERY')?>
        <input type="search" name="q" value="<?=htmlspecialcharsbx($arResult['VALUES']['q'])?>">
    </label>
    <label>
        <?=Loc::getMessage('DEMO_SIMPLE_FILTER_PRICE_FROM')?>
        <input type="number" name="price_from" value="<?=htmlspecialcharsbx($arResult['VALUES']['price_from'])?>">
    </label>
    <label>
        <?=Loc::getMessage('DEMO_SIMPLE_FILTER_PRICE_TO')?>
        <input type="number" name="price_to" value="<?=htmlspecialcharsbx($arResult['VALUES']['price_to'])?>">
    </label>
    <label>
        <input type="checkbox" name="available" value="Y" <?=$arResult['VALUES']['available'] === 'Y' ? 'checked' : ''?>>
        <?=Loc::getMessage('DEMO_SIMPLE_FILTER_AVAILABLE')?>
    </label>
    <button type="submit"><?=Loc::getMessage('DEMO_SIMPLE_FILTER_SUBMIT')?></button>
</form>
