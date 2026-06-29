<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

class DemoBreadcrumbsExtendedComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        global $APPLICATION;

        $this->arResult['ITEMS'] = [];
        $chain = $APPLICATION->GetNavChain(false, 0, false, true);

        foreach ($chain as $item) {
            $this->arResult['ITEMS'][] = [
                'TITLE' => (string)$item['TITLE'],
                'LINK' => (string)$item['LINK'],
            ];
        }

        $title = trim((string)($this->arParams['ADD_LAST_TITLE'] ?? ''));
        if ($title !== '') {
            $this->arResult['ITEMS'][] = [
                'TITLE' => $title,
                'LINK' => (string)($this->arParams['ADD_LAST_URL'] ?? ''),
            ];
        }

        $this->includeComponentTemplate();
    }
}
