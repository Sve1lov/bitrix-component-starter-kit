<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;

class DemoCatalogCardsComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $this->arResult['ITEMS'] = [];

        if (!Loader::includeModule('iblock')) {
            $this->arResult['ERROR'] = 'Модуль iblock не подключён';
            $this->includeComponentTemplate();
            return;
        }

        $iblockId = (int)($this->arParams['IBLOCK_ID'] ?? 0);
        if ($iblockId <= 0) {
            $this->arResult['ERROR'] = 'Не задан IBLOCK_ID';
            $this->includeComponentTemplate();
            return;
        }

        $filter = [
            'IBLOCK_ID' => $iblockId,
            'ACTIVE' => 'Y',
        ];

        $sectionId = (int)($this->arParams['SECTION_ID'] ?? 0);
        if ($sectionId > 0) {
            $filter['SECTION_ID'] = $sectionId;
            $filter['INCLUDE_SUBSECTIONS'] = 'Y';
        }

        $select = ['ID', 'IBLOCK_ID', 'NAME', 'DETAIL_PAGE_URL', 'PREVIEW_PICTURE', 'PREVIEW_TEXT'];
        $limit = max(1, (int)($this->arParams['ELEMENT_COUNT'] ?? 6));
        $rows = CIBlockElement::GetList(['SORT' => 'ASC', 'ID' => 'DESC'], $filter, false, ['nTopCount' => $limit], $select);
        $rows->SetUrlTemplates();

        while ($item = $rows->GetNext()) {
            $item['PICTURE_SRC'] = '';
            if ((int)$item['PREVIEW_PICTURE'] > 0) {
                $picture = CFile::GetFileArray((int)$item['PREVIEW_PICTURE']);
                $item['PICTURE_SRC'] = is_array($picture) ? (string)$picture['SRC'] : '';
            }

            $this->arResult['ITEMS'][] = $item;
        }

        $this->includeComponentTemplate();
    }
}
