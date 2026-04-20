<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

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
$template = $arResult["VARIABLES"]["TYPE"] ?: "";

if (empty($template) || !in_array($template, ["detail", "remove", "edit"])) {
    $template = "edit";
}

$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    [
        "POPUP_COMPONENT_NAME" => "ithive:ipr.events.templates",
        "POPUP_COMPONENT_TEMPLATE_NAME" => $template,
        "POPUP_COMPONENT_PARAMS" => [
            "SEF_MODE" => "Y",
            "ID" => $arResult["VARIABLES"]["ID"] ?: 0,
            "TYPE" => $template,
            "OFFER" => true
        ],
        "USE_BACKGROUND_CONTENT" => false,
        "USE_UI_TOOLBAR" => "Y",
        "PAGE_MODE" => false,
        "USE_PADDING" => false,
        "PAGE_MODE_OFF_BACK_URL" => Url::eventsOffers()
    ],
    $component
);