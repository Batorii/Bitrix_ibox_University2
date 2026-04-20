<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Iblock\ElementTable;
use IPR\Element;
use IPR\Helpers\User;

class IprEventsMenuComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $this->prepareResult();
        $this->includeComponentTemplate();
    }

    protected function prepareResult()
    {
        global $APPLICATION;
        $iblockId = Element::getIblockIdByCode("ipr_events");
        $count = ElementTable::getRow([
            "runtime" => [
                "cnt" => [
                    "data_type" => "integer",
                    "expression" => [
                        "COUNT(%s)",
                        "ID",
                    ],
                ],
            ],
            "select" => [
                "cnt",
            ],
            "filter" => [
                "IBLOCK_ID" => $iblockId,
                "ACTIVE" => "N",
            ],
        ])["cnt"];
        $items = [
            [
                "ID" => "list",
                "TEXT" => Loc::getMessage("IPR_EVENTS_MENU_LISTS"),
                "HREF" => "/university/events/",
            ],
            [
                "ID" => "calendar",
                "TEXT" => Loc::getMessage("IPR_EVENTS_MENU_CALENDAR"),
                "HREF" => "/university/events/calendar/",
            ],
        ];
        
        $userId = CurrentUser::get()->getId();

        if (User::canEditEventsElements($userId)) {
            $items[] =
            [
                "ID" => "offers",
                "TEXT" => Loc::getMessage("IPR_EVENTS_MENU_OFFERS"),
                "HREF" => "/university/events/offers/",
                "COUNT" => $count,
                "COUNTER_CLASS" => $count > 0 ? "--danger" : "",
            ];
        }

        $itemsMap = array_column($items, "ID", "HREF");
        $this->arResult = [
            "PANEL_ID" => "event_toolbar",
            "SELECTED_ID" => $itemsMap[$APPLICATION->GetCurPage()] ?: "",
            "ITEMS" => $items,
        ];
    }
}