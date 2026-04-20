<?php

use Bitrix\Iblock\SectionTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\UI\Buttons\Button;
use Bitrix\UI\Buttons\Color;
use Bitrix\UI\Buttons\JsCode;
use Bitrix\UI\Buttons\Icon;

use IPR\Action;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
CModule::IncludeModule("iblock");
global $USER;
# region Prepare params
$arParams["POSITIONS_ELEMENT_URL"] = trim($arParams["POSITIONS_ELEMENT_URL"]);
$arParams["FOLDER"] = $arParams["FOLDER"]?:'/university/positions/';
$arParams["URL_TEMPLATES"]["positions_edit"] = $arParams["URL_TEMPLATES"]["positions_edit"]?:'edit/#ELEMENT_ID#/';
$arParams["URL_TEMPLATES"]["positions_copy"] = $arParams["URL_TEMPLATES"]["positions_copy"]?:'copy/#ELEMENT_ID#/';
# endregion
$arUser = CUser::GetByID($USER->GetID())->Fetch();
$arResult["CANVIEW"] = \IPR\Position::CanView($USER->GetID());

$request = \Bitrix\Main\Context::getCurrent()->getRequest();
$arResult["IS_ADMIN_SECTION"] = $request->isAdminSection();

$filterPositions = [
    "IBLOCK_ID" => $arParams['IBLOCK_ID'],
    "ACTIVE_DATE" => "Y",
    "ACTIVE" => "Y"
];

//Get position sections
$arSectionsFilter = [];
$arSectionsData = [];
$arSectionsFilter[''] = Loc::getMessage("POSITION_LIST_FILTER_ANY_SECTION");

$rsSection = SectionTable::getList([
    "select" => array("ID", "NAME", "DEPTH_LEVEL", "LEFT_MARGIN", "RIGHT_MARGIN"),
    "filter" => ["IBLOCK_ID" => $arParams["IBLOCK_ID"]],
    "order" => ["left_margin" => "asc"]
]);
while ($arSection = $rsSection->fetch()) {
    while ($arSection["DEPTH_LEVEL"] > 0){
        $arSectionsFilter[$arSection["ID"]] .= ". ";
        $arSection["DEPTH_LEVEL"]--;
    }
    $arSectionsFilter[$arSection["ID"]] .= $arSection["NAME"];

    $arSectionsData[$arSection["ID"]]["NAME"] = $arSection["NAME"];
    $arSectionsData[$arSection["ID"]]["LEFT_MARGIN"] = $arSection["LEFT_MARGIN"];
    $arSectionsData[$arSection["ID"]]["RIGHT_MARGIN"] = $arSection["RIGHT_MARGIN"];
}

//filter fields
$arResult["FILTER_DATA"] = [
    [
        "id" => "POSITION_SECTION",
        "name" => Loc::getMessage("POSITION_LIST_FILTER_SECTION"),
        "type" => "list",
        "items" => $arSectionsFilter,
        "params" => []
    ]
];

//apply filter
if(!$arResult["IS_ADMIN_SECTION"]) {
    $filterOption = new Bitrix\Main\UI\Filter\Options("ithive_ipr_positions");
    $itemsFilter = $filterOption->getFilter();

    foreach ($itemsFilter as $key => $arFilterVal) {
        if ($key == "POSITION_SECTION") {
            $subsectionListIds = [];
            $resSubsectionList = CIBlockSection::GetList(
                ['LEFT_MARGIN' => 'ASC'],
                [
                    'IBLOCK_ID' => $arParams["IBLOCK_ID"],
                    'LEFT_MARGIN' => $arSectionsData[$arFilterVal]["LEFT_MARGIN"],
                    'RIGHT_MARGIN' => $arSectionsData[$arFilterVal]["RIGHT_MARGIN"]
                ],
                false,
                ["ID"]
            );

            while ($section = $resSubsectionList->fetch())
            {
                $subsectionListIds[] = $section["ID"];
            }

            if (!empty($subsectionListIds)){
                $filterPositions["SECTION_ID"] = $subsectionListIds;
            }
        }
    }

}

//Get positions list
$arSelect = array("ID", "IBLOCK_ID", "NAME", "DETAIL_PAGE_URL", "PROPERTY_*");
$res = CIBlockElement::GetList(array(), $filterPositions, false, array(), $arSelect);
$checkContext = \Bitrix\Main\Context::getCurrent()->getRequest();

while ($ob = $res->GetNextElement()) {
    $arItem = $ob->GetFields();
    $arItem['PROPERTIES'] = $ob->GetProperties();

    $arResult['POSITIONS'][$arItem['ID']] = $arItem;
}

foreach ($arResult['POSITIONS'] as $key => $arItem) {
    $propLevel = ($key == $arUser['UF_POSITION']) ? ["LEVELUP", "LEVELUP_HOR"] : ["LEVELUP"];

    foreach ($propLevel as $prop) {
        if (!empty($arItem['PROPERTIES'][$prop]['VALUE'])) {
            $isNextLevel = false;
            foreach ($arItem['PROPERTIES'][$prop]['VALUE'] as $nextlevel) {
                $relation['FROM'] = $arItem['ID'];
                $relation['FROM_LEVEL'] = $arItem['PROPERTIES']['LEVEL']['VALUE'];
                $relation['TO'] = $nextlevel;
                $relation['TO_LEVEL'] = $arResult['POSITIONS'][$nextlevel]['PROPERTIES']['LEVEL']['VALUE'];
                if ($relation['TO_LEVEL'] > $relation['FROM_LEVEL']) $isNextLevel = true;
                $arResult['RELATIONS'][$arItem['PROPERTIES']['LEVEL']['VALUE']][] = $relation;
            }
        }
        if (!$isNextLevel) $arResult['POSITIONS'][$key]['NONEXT'] = "Y";
        if ($key == $arUser['UF_POSITION']) $arResult['POSITIONS'][$key]['CURRENT'] = "Y";
    }
}

$arResult['ADMIN_RIGHT'] = Action::checkUserIPRGroupOrAdmin();

# region Toolbar

// Add filter

if (!$arResult['IS_ADMIN_SECTION']) {
    Toolbar::addFilter([
        'FILTER_ID' => 'ithive_ipr_positions',
        'FILTER' => $arResult['FILTER_DATA'],
        'ENABLE_LABEL' => true,
        'ENABLE_LIVE_SEARCH' => true,
        'RESET_TO_DEFAULT_MODE' => true,
        "AJAX_MODE" => "N",
    ]);
}

if ($arResult['ADMIN_RIGHT']) {

    // Add settings button with sub button
    $button = new Button([
        'color' => Color::LIGHT_BORDER,
        'icon' => Icon::SETTINGS,
        'menu' => [
            'id' => 'position_settings',
            'items' => [
                [
                    'text' => Loc::getMessage('CREATE_PROFILE'),
                    'onclick' => new JsCode(
                        'openSlider(`new`); this.close()'
                    ),
                ],
            ],
        ],
    ]);
    Toolbar::addButton($button);

}

# endregion

$this->IncludeComponentTemplate();
