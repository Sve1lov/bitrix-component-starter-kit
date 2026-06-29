<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Sale;

class DemoBasketCounterComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $this->arResult = [
            'COUNT' => 0,
            'BASKET_URL' => (string)($this->arParams['BASKET_URL'] ?? '/personal/cart/'),
            'SALE_AVAILABLE' => Loader::includeModule('sale'),
        ];

        if ($this->arResult['SALE_AVAILABLE']) {
            $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), SITE_ID);
            foreach ($basket as $basketItem) {
                if ($basketItem->canBuy()) {
                    $this->arResult['COUNT'] += (float)$basketItem->getQuantity();
                }
            }
        }

        $this->includeComponentTemplate();
    }
}
