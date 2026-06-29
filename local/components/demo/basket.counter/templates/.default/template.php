<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>
<a class="demo-basket-counter" href="<?=htmlspecialcharsbx($arResult['BASKET_URL'])?>">
    <?=Loc::getMessage('DEMO_BASKET_COUNTER_TITLE')?>:
    <span><?=htmlspecialcharsbx((string)$arResult['COUNT'])?></span>
</a>
<?php if (!$arResult['SALE_AVAILABLE']): ?>
    <span class="demo-basket-counter__note"><?=Loc::getMessage('DEMO_BASKET_COUNTER_NO_SALE')?></span>
<?php endif; ?>
