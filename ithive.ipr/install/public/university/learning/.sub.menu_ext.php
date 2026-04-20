<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

IncludeModuleLangFile($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/ithive.ipr/public/university/learning/.sub.menu_ext.php');

if (\Bitrix\Main\Loader::includeModule("ithive.ipr")) {
    $menuItems = [
        [
            Loc::getMessage("MENU_TRAINING_COURSES_LIST"),
            "/university/learning/",
            [],
            [],
            ""
        ],
        [
            Loc::getMessage("MENU_TRAINING_COURSES_RESULTS"),
            "/university/learning/gradebook.php",
            [],
            [],
            ""
        ],
        [
            Loc::getMessage("MENU_TRAINING_SUMMARY"),
            "/university/learning/sum/sum_table.php",
            [],
            [],
            "\Bitrix\Main\Engine\CurrentUser::get()->isAdmin() || \CSite::InGroup ([\Bitrix\Main\Config\Option::get('ithive.ipr', 'ipr_group')])"
        ],
        [
            Loc::getMessage("MENU_TRAINING_SUMMARY_SETTINGS"),
            "/university/learning/sum/settings.php",
            [],
            [],
            "\Bitrix\Main\Engine\CurrentUser::get()->isAdmin() || \CSite::InGroup ([\Bitrix\Main\Config\Option::get('ithive.ipr', 'ipr_group')])"
        ]
    ];

    $aMenuLinks = $menuItems;
}

