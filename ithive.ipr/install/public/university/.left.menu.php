<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use IPR\Helpers\Url;

IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT']. '/bitrix/modules/ithive.ipr/public/university/.left.menu.php');

$aMenuLinks = [];

$aMenuLinks[] = [
    Loc::getMessage("MENU_LK_IPR"),
    "/university/",
    [],
    [],
    ""
];

if (Option::get("ithive.ipr", "show_news") === 'Y') {
    $aMenuLinks[] = [
        Loc::getMessage("MENU_NEWS_IPR"),
        "/university/news/",
        [],
        [],
        ""
    ];
}

$aMenuLinks[] = [
    Loc::getMessage("MENU_ONLINE_IPR"),
    "/university/learning/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_LIBRARY_IPR"),
    "/library/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_POSITION_IPR"),
    "/university/positions/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_COMPITENS_IPR"),
    "/university/competenties/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_PROGRAM_TEMPLATES"),
    "/university/programs/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_BOARD_IPR"),
    "/university/dashboard/",
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_BOARD_EVENTS"),
    Url::events(),
    [],
    [],
    ""
];

$aMenuLinks[] = [
    Loc::getMessage("MENU_PROGRAM_ONTHEPLACE"),
    Url::ontheplaceList(),
    [],
    [],
    ""
];

?>