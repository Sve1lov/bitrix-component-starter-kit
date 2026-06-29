<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Context;

class DemoSimpleFilterComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $request = Context::getCurrent()->getRequest();
        $query = trim((string)$request->getQuery('q'));
        $priceFrom = trim((string)$request->getQuery('price_from'));
        $priceTo = trim((string)$request->getQuery('price_to'));
        $available = (string)$request->getQuery('available') === 'Y';

        $filter = [];
        if ($query !== '') {
            $filter['%NAME'] = $query;
        }
        if ($priceFrom !== '' && is_numeric($priceFrom)) {
            $filter['>=' . (string)$this->arParams['PRICE_FIELD']] = (float)$priceFrom;
        }
        if ($priceTo !== '' && is_numeric($priceTo)) {
            $filter['<=' . (string)$this->arParams['PRICE_FIELD']] = (float)$priceTo;
        }
        if ($available) {
            $filter[(string)$this->arParams['FLAG_FIELD']] = 'Y';
        }

        $filterName = preg_replace('/[^A-Za-z0-9_]/', '', (string)($this->arParams['FILTER_NAME'] ?? 'arrFilter')) ?: 'arrFilter';
        $GLOBALS[$filterName] = $filter;

        $this->arResult = [
            'FILTER_NAME' => $filterName,
            'FILTER' => $filter,
            'VALUES' => [
                'q' => $query,
                'price_from' => $priceFrom,
                'price_to' => $priceTo,
                'available' => $available ? 'Y' : 'N',
            ],
        ];

        $this->includeComponentTemplate();
    }
}
