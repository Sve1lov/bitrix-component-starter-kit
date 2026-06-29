<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>
<?php if (!empty($arResult['ERROR'])): ?>
    <div class="demo-error"><?=htmlspecialcharsbx($arResult['ERROR'])?></div>
<?php elseif (empty($arResult['ITEMS'])): ?>
    <div class="demo-empty"><?=Loc::getMessage('DEMO_CATALOG_CARDS_EMPTY')?></div>
<?php else: ?>
    <div class="demo-catalog-cards">
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <article class="demo-catalog-card">
                <?php if ($item['PICTURE_SRC'] !== ''): ?>
                    <img src="<?=htmlspecialcharsbx($item['PICTURE_SRC'])?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>">
                <?php endif; ?>
                <h3><a href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>"><?=htmlspecialcharsbx($item['NAME'])?></a></h3>
                <?php if ($item['PREVIEW_TEXT'] !== ''): ?>
                    <p><?=htmlspecialcharsbx($item['PREVIEW_TEXT'])?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
