<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\ORM\Fields\ExpressionField;
use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\UserTable;
use Bitrix\Main\Config\Option;
use Bitrix\Iblock\Iblock;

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
$filterId = "events_list";
$moduleOptions = Option::getForModule("ithive.ipr");

// We get a list of all the values of competencies in the array format ID => NAME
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
        "ACTIVE" => "Y"
    ],
    "runtime" => [
        new ExpressionField(
            "HOST_VALUE_INT",
            "CAST(%s AS DECIMAL)",
            ["HOST.VALUE"]
        ),
        new ReferenceField(
            "USER_HOST",
            UserTable::class,
            Join::on("this.HOST_VALUE_INT", "ref.ID")
        )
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
        "name" => Loc::getMessage("NAME_TITLE"),
        "default" => true,
    ],
    // Duration - search by number: from, yes, interval, etc.
    "DURATION" => [
        "id" => "DURATION",
        "name" => Loc::getMessage("DURATION_FILTER"),
        "type" => "number",
        "default" => true,
    ],
    // Required for - multiple choice from the list of competencies with search by name
    "REQUIRED" => [
        "id" => "REQUIRED",
        "name" => Loc::getMessage("REQUIRED_FOR_FILTER"),
        "type" => "entity_selector",
        "params" => [
            "multiple" => "Y",
            "dialogOptions" => [
                "items" => (!empty($arEnums["COMPETENCIES"]) ? $makeDialogItems($arEnums["COMPETENCIES"]) : []),
                "tabs" => [
                    [
                        "id" => "base-tab",
                        "title" => Loc::getMessage("REQUIRED_FOR_FILTER"),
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
    // Recommended for - multiple choice from the list of competencies with search by name
    "RECOMMENDED" => [
        "id" => "RECOMMENDED",
        "name" => Loc::getMessage("RECOMMENDED_FOR_FILTER"),
        "type" => "entity_selector",
        "params" => [
            "multiple" => "Y",
            "dialogOptions" => [
                "items" => (!empty($arEnums["COMPETENCIES"]) ? $makeDialogItems($arEnums["COMPETENCIES"]) : []),
                "tabs" => [
                    [
                        "id" => "base-tab",
                        "title" => Loc::getMessage("RECOMMENDED_FOR_FILTER"),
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
    // Organizer - multiple selection from the list of employees with a FI search
    "HOST" => [
        "id" => "HOST",
        "name" => Loc::getMessage("ORGANIZER_FILTER"),
        "type" => "entity_selector",
        "params" => [
            "multiple" => "Y",
            "dialogOptions" => [
                "items" => (!empty($arEnums["ORGANIZER"]) ? $makeDialogItems($arEnums["ORGANIZER"]) : []),
                "tabs" => [
                    [
                        "id" => "base-tab",
                        "title" => Loc::getMessage("ORGANIZER_FILTER"),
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
    // Venue - search by substring
    "PLACE" => [
        "id" => "PLACE",
        "name" => Loc::getMessage("VENUE_FILTER"),
        "type" => "string",
        "default" => true,
    ],
    // Date of creation (not output initially, but can be output via the setting)
    "DATE_CREATE" => [
        "id" => "DATE_CREATE",
        "name" => Loc::getMessage("DATE_CREATION_FILTER"),
        "type" => "date",
    ],
    // Who created it (it is not output initially, but it can be output through the setting)
    "CREATED_BY" => [
        "id" => "CREATED_BY",
        "name" => Loc::getMessage("USER_CREATED_FILTER"),
        "type" => "dest_selector",
        "params" => [
            "context" => "CREATED_BY",
            "contextCode" => "U",
            "multiple" => "Y",
        ]
    ],
    // Date of change (not output initially, but can be output via the setting)
    "TIMESTAMP_X" => [
        "id" => "TIMESTAMP_X",
        "name" => Loc::getMessage("DATE_UPDATE_FILTER"),
        "type" => "date",
    ],
    // Who changed it (it is not output initially, but it can be output through the setting)
    "MODIFIED_BY" => [
        "id" => "MODIFIED_BY",
        "name" => Loc::getMessage("USER_UPDATE_FILTER"),
        "type" => "dest_selector",
        "params" => [
            "context" => "MODIFIED_BY",
            "contextCode" => "U",
            "multiple" => "Y",
        ]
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