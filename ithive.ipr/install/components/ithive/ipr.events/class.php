<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;

/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */

 class IrpEventsComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        if (!Loader::IncludeModule("ithive.ipr")) {
            return;
        };

        $componentPage = "list";
        $arDefaultUrlTemplates404 = [
            "list" => "/",
            "show" => "#ID#/#TYPE#/",
            "calendar" => "calendar/",
            "calendarAdd" => "calendar/add/",
            "offers" => "offers/",
            "showOffers" => "offers/#ID#/#TYPE#/",
        ];
        $arDefaultVariableAliases404 = [];
        $arComponentVariables = [
            "ID",
            "TYPE",
        ];
        $arVariables = [];

        $arUrlTemplates = CComponentEngine::MakeComponentUrlTemplates($arDefaultUrlTemplates404, $this->arParams["SEF_URL_TEMPLATES"]);
        $arVariableAliases = CComponentEngine::MakeComponentVariableAliases($arDefaultVariableAliases404, $this->arParams["VARIABLE_ALIASES"]);
        $componentPage = CComponentEngine::ParseComponentPath($this->arParams["SEF_FOLDER"], $arUrlTemplates, $arVariables);
        if (!(is_string($componentPage) && isset($componentPage[0]) && isset($arDefaultUrlTemplates404[$componentPage]))) {
            $componentPage = "list";
        }
        CComponentEngine::InitComponentVariables($componentPage, $arComponentVariables, $arVariableAliases, $arVariables);

        $this->arResult = [
            "URL_TEMPLATES" => $arUrlTemplates,
            "VARIABLES" => $arVariables,
            "ALIASES" => $arVariableAliases,
        ];

        \CJSCore::Init(["ipr_calendar_event"]);
        $this->includeComponentTemplate($componentPage);
    }
}