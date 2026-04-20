<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Context;
use IPR\Helpers\Url;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

$this->setFrameMode(true);
$request = Context::getCurrent()->getRequest();
$section = $request["SECTION"] ?: 0;
$event = $request["EVENT_ID"] ?: 0;
$data = [
    "DATE" => $request["DATE"] ?: false,
    "TIME_START" => $request["TIME_START"] ?: false,
    "TIME_END" => $request["TIME_END"] ?: false,
    "NAME" => $request["NAME"] ?: "",
    "DESCRIPTION" => $request["DESCRIPTION"] ?: "",
    "HOST" => [
        "ID" => $request["HOST_ID"] ? $request["HOST_ID"][0] : 0,
    ],
    "DURATION" => $request["DURATION"] ?: 0,
    "REMIND" => $request["REMIND"] ?: [],
    "PLACE" => [
        "ID" => $request["PLACE_ID"] ?: 0,
        "NAME" => $request["PLACE_NAME"] ?: ""
    ],
];

$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    [
        "POPUP_COMPONENT_NAME" => "ithive:ipr.events.templates",
        "POPUP_COMPONENT_TEMPLATE_NAME" => "calendar",
        "POPUP_COMPONENT_PARAMS" => [
            "SEF_MODE" => "Y",
            "TYPE" => "calendar",
            "SECTION_ID" => $section,
            "EVENT_ID" => $event,
            "DATA" => $data,
        ],
        "USE_BACKGROUND_CONTENT" => false,
        "USE_UI_TOOLBAR" => "Y",
        "PAGE_MODE" => false,
        "USE_PADDING" => false,
        "PAGE_MODE_OFF_BACK_URL" => Url::eventsCalendar()
    ],
    $component
);