<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Iblock\Iblock;
use IPR\Helpers\User;
use IPR\Helpers\Url;

/**
* @global CMain $APPLICATION
*/

Loc::loadMessages(__FILE__);

class IprEventsCalendarComponent extends \CBitrixComponent
{
    public string $iblockId;
    public string $calendarType = "company_calendar";

    public function __construct($component = null)
    {
        $isModule = Loader::IncludeModule("ithive.ipr") && Loader::IncludeModule("iblock") && Loader::IncludeModule("calendar") && Loader::IncludeModule("socialnetwork");

        if (!$isModule) {
            return;
        };
        
        $this->iblockId = (int) Option::get("ithive.ipr", "ipr_iblock_activity", 0);
        
        if (!$this->iblockId) {
            return;
        }
        
        parent::__construct($component);
    }
    
    public function executeComponent()
    {
        $userId = CurrentUser::get()->getId();
        $this->arResult["IS_EDIT"] = User::canEditEventsElements($userId) ? 1 : 0;

        $this->getEvents();
        $this->includeComponentTemplate();
    }

    /**
    * Getting the event ID
    */
    protected function getEvents()
    {
        $this->arResult["EVENT_IDS"] = [];
        $this->arResult["SECTIONS"] = [];
        $this->arResult["CALENDAR_URL"] = str_replace("#ID#", 0, Url::eventsCalendarAdd());
        $entity = Iblock::wakeUp($this->iblockId)->getEntityDataClass();
        $dbItems = $entity::getList([
            "select" => ["ID", "LINK_EVENT_VALUE" => "LINK_EVENT.VALUE",  "SECTIONS_ID" => "SECTIONS.ID"],
        ])->fetchAll();
        $sections = [];
        $events = [];

        if ($dbItems) {
            foreach ($dbItems as $item) {
                if ($item["LINK_EVENT_VALUE"]) {
                    $ids = explode("|", $item["LINK_EVENT_VALUE"]);

                    foreach ($ids as $id) {
                        $id = trim($id);

                        if ($id) {
                            $events[$id] = ($item["SECTIONS_ID"] && array_key_exists($item["SECTIONS_ID"], $sections)) ? $sections[$item["SECTIONS_ID"]] : [];
                            $this->arResult["EVENT_IDS"][] = $id;
                        }
                    }
                }
            }

            if ($events) {
                $arEvents = CCalendarEvent::GetList(["arFilter" => ["ID" => array_keys($events), "ACTIVE" => "Y", "DELETED" => "N"], "checkPermissions" => false]);
                $arEventsDates = [];
                foreach ($arEvents as $arEvent) {
                    $month = (int) date("m", strtotime($arEvent["DATE_FROM"]));
                    $day = (int) date("d", strtotime($arEvent["DATE_FROM"]));
                    $arEventsDates[$month][$day][$arEvent["ID"]] = strtotime($arEvent["DATE_FROM"]);
                    $sections[] = $arEvent["SECTION_ID"];
                }

                if ($arEventsDates) {
                    foreach ($arEventsDates as $month => $item) {
                        foreach ($item as $day => $event) {
                            asort($event);

                            foreach ($event as $id => $v) {
                                $this->arResult["DATES"][$month][$day][] = $id;
                            }
                        }
                    }
                }

                if ($sections) {
                    $sections = array_unique($sections);
                    $dbSections = CCalendarSect::GetList(["arFilter" => ["ID" => $sections], "checkPermissions" => false]);
    
                    if ($dbSections) {
                        $this->arResult["SECTIONS"] = array_combine(array_column($dbSections, "ID"), $dbSections);
                    }
                }
            }
        }
    }
}