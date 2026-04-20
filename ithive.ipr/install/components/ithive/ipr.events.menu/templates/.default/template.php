<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

/**
 * @global CMain $APPLICATION
 * @var array $arResult
 * @var array $arParams
 */

ob_start();
$APPLICATION->IncludeComponent("ithive:library.interface.toolbar", "", [
    "PANEL_ID" => "event_toolbar",
    "SELECTED_ID" => $arResult["SELECTED_ID"],
    "ITEMS" => $arResult["ITEMS"],
]);

$customHtml = ob_get_clean();
$APPLICATION->AddViewContent("below_pagetitle", $customHtml, 20000);