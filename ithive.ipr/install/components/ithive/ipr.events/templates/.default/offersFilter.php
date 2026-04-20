<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\ExpressionField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\UserTable;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;
use IPR\Helpers\Section;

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

Loc::loadMessages(__FILE__);
$filterId = "events_list_offers";
$moduleOptions = Option::getForModule("ithive.ipr");

//  We get a list of all the values of competencies in the array format ID => NAME
if (!$moduleOptions["ipr_iblock_competenties"] || !$moduleOptions["ipr_iblock_activity"]) {
    return;
}

$compEntity = Iblock::wakeUp($moduleOptions["ipr_iblock_competenties"])->getEntityDataClass();
$productIterator = $compEntity::getList([
    "select" => ["ID", "NAME"],
    "filter" => [
        "ACTIVE" => "Y",
    ],
    "cache" => ["ttl" => 3600],
]);

while ($arItem = $productIterator->fetch()) {
    $arEnums["COMPETENCIES"][$arItem["ID"]] = $arItem["NAME"];
}

// We get the list of Organizers from the information block (binding to the user)
$formatName = \CSite::GetNameFormat();
$formatName = str_replace("#", "", $formatName);
$formated = explode(" ", $formatName);

$arSelect = ["ID", "HOST", "NAME", "USER_ID" => "USER_HOST.ID"];

foreach ($formated as $value) {
    $arSelect["USER_" . $value] = "USER_HOST.{$value}";
}

$eventsEntity = Iblock::wakeUp($moduleOptions["ipr_iblock_activity"])->getEntityDataClass();
$productIterator = $eventsEntity::getList([
    "filter" => [
        "ACTIVE" => "N",
    ],
    "runtime" => [
        new ExpressionField(
            "HOST_VALUE_INT",
            "CAST(%s AS DECIMAL)",
            ["HOST.VALUE"]
        ),
        new Reference("USER_HOST", UserTable::class, Join::on("this.HOST_VALUE_INT", "ref.ID")),
    ],
    "select" => $arSelect
])->fetchAll();

if ($productIterator) {
    foreach ($productIterator as $item) {
        $name = "";

        foreach ($formated as $value) {
            $name .= " " . $item["USER_" . $value];
        }

        $arEnums["ORGANIZER"][$item["USER_ID"]] = trim($name);
    }
}

$arEnums["SECTIONS"] = [];
$sections = Section::getSectionList($moduleOptions["ipr_iblock_activity"], 0, [], ["ACTIVE" => "Y"], ["ID", "NAME"]);

if ($sections) {
    foreach ($sections as $section) {
        $arEnums["SECTIONS"][$section["ID"]] = $section["NAME"];
    }
}

$makeDialogItems = function ($itemsMap) {
    return array_map(function ($id, $title) {
        return [
            "id" => $id,
            "title" => $title,
            "entityId" => "base-entity",
            "tabs" => "base-tab",
        ];
    }, array_keys($itemsMap), $itemsMap);
};

$filterData = [
    "NAME" => [
        "id" => "NAME",
        "name" => Loc::getMessage("OFFER_NAME"),
        "default" => true,
    ],
    "DETAIL_TEXT" => [
        "id" => "DETAIL_TEXT",
        "name" => Loc::getMessage("OFFER_DETAIL_TEXT"),
        "default" => false,
    ],
    "LINK" => [
        "id" => "LINK",
        "name" => Loc::getMessage("OFFER_LINK"),
        "default" => true,
    ],
    "PRICE" => [
        "id" => "PRICE",
        "name" => Loc::getMessage("OFFER_PRICE"),
        "type" => "number",
        "default" => true,
    ],
    "SECTIONS" => [
        "id" => "SECTIONS",
        "name" => Loc::getMessage("OFFER_SECTIONS"),
        "type" => "entity_selector",
        "params" => [
            "multiple" => "Y",
            "dialogOptions" => [
                "items" => (!empty($arEnums["SECTIONS"]) ? $makeDialogItems($arEnums["SECTIONS"]) : []),
                "tabs" => [
                    [
                        "id" => "base-tab",
                        "title" => Loc::getMessage("OFFER_SECTIONS"),
                    ],
                ],
                "showAvatars" => false,
                "dropdownMode" => false,
                "recentTabOptions" => [
                    "visible" => false
                ]
            ],
        ],
        "default" => true,
    ],
    "DATE_CREATE" => [
        "id" => "DATE_CREATE",
        "name" => Loc::getMessage("OFFER_DATE_CREATE"),
        "type" => "date",
        "default" => true,
    ],
    "CREATED_BY" => [
        "id" => "CREATED_BY",
        "name" => Loc::getMessage("OFFER_CREATED"),
        "type" => "dest_selector",
        "params" => [
            "context" => "CREATED_BY",
            "contextCode" => "U",
            "multiple" => "Y",
        ],
        "default" => true,
    ],
    "TIMESTAMP_X" => [
        "id" => "TIMESTAMP_X",
        "name" => Loc::getMessage("OFFER_DATE_UPDATE"),
        "type" => "date",
        "default" => false,
    ],
    "MODIFIED_BY" => [
        "id" => "MODIFIED_BY",
        "name" => Loc::getMessage("OFFER_UPDATED"),
        "type" => "dest_selector",
        "params" => [
            "context" => "MODIFIED_BY",
            "contextCode" => "U",
            "multiple" => "Y",
        ],
        "default" => false,
    ],
];

$APPLICATION->IncludeComponent(
    "bitrix:main.ui.filter",
    "",
    [
        "FILTER_ID" => $filterId,
        "GRID_ID" => $filterId,
        "FILTER" => $filterData,
        "ENABLE_LIVE_SEARCH" => false,
        "ENABLE_LABEL" => true,
        "AJAX_MODE" => "N",
    ],
    $component
);