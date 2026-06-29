<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<?php if (!empty($arResult['ITEMS'])): ?>
    <nav class="demo-breadcrumbs" aria-label="breadcrumb">
        <?php foreach ($arResult['ITEMS'] as $index => $item): ?>
            <?php $isLast = $index === count($arResult['ITEMS']) - 1; ?>
            <?php if (!$isLast && $item['LINK'] !== ''): ?>
                <a href="<?=htmlspecialcharsbx($item['LINK'])?>"><?=htmlspecialcharsbx($item['TITLE'])?></a>
            <?php else: ?>
                <span><?=htmlspecialcharsbx($item['TITLE'])?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>
