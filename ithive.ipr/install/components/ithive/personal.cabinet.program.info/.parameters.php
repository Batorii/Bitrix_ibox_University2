<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

if (!CModule::IncludeModule("iblock")) {
    return;
}

$arPropertyStatus = [];
$resPropertyStatusValues = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_ipr"), "CODE" => "STATUS"]);
while ($enumValue = $resPropertyStatusValues->fetch()) {
    $arPropertyStatus[$enumValue["XML_ID"]] = $enumValue["VALUE"];
}

$arComponentParameters = [
    "GROUPS" => [],
    "PARAMETERS" => [
        "USER_ID" => [
            "NAME" => Loc::getMessage("USER_ID"),
            "TYPE" => "NUMBER",
        ],
        "FILTER_PROGRAMS_ONLY_STATUSES" => [
            "NAME" => Loc::getMessage("FILTER_PROGRAMS_ONLY_STATUSES"),
            "TYPE" => "LIST",
            "VALUES" => $arPropertyStatus,
            "MULTIPLE" => "Y"
        ],
        "HIDE_LAUNCH_PROGRAMS" => [
            "NAME" => Loc::getMessage("HIDE_LAUNCH_PROGRAMS"),
            "TYPE" => "CHECKBOX",
        ]
    ]
]

?>
