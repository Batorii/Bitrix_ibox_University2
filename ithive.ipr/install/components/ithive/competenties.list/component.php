<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Loader;
use \Bitrix\Main\UserTable;
use IPR\Competency;

CModule::IncludeModule("iblock");
$arParams["COMPETENTIES_ELEMENT_URL"] = trim($arParams["COMPETENTIES_ELEMENT_URL"]);

global $USER;
$arUser = UserTable::getRow(
    [
        'filter' => ['ID' => $USER->GetID()],
        'select' => [
            'NAME', 'ID', 'LOGIN', 'LAST_NAME', 'SECOND_NAME', 'UF_COMP_SUPPORT', 'UF_COMPETENTIES'
        ]
    ]);
$arUser['FORMAT_NAME'] = CUser::FormatName(CSite::GetNameFormat(), $arUser, true);
$arResult['USER'] = $arUser;

$arResult['ASSESSMENT_360_ENABLED'] = Loader::includeModule('ithive.assessment360');

$arResult['ALLOW_EDIT_BUTTON'] = false;
$arResult['ALLOW_EDIT_COMPETECE'] = false;
$arResult['ALLOW_CONTROL_COMPETECE'] = false;
if($USER->IsAdmin())
{
    $arResult['ALLOW_EDIT_BUTTON'] = true;
    $arResult['ALLOW_EDIT_COMPETECE']=true;
    $arResult['ALLOW_CONTROL_COMPETECE'] = true;
}
$CompetenceEditGroup = Option::get("ithive.ipr", "ipr_group");
if($CompetenceEditGroup)
{
    $arCurrentUserGroups=$USER->GetUserGroupArray();
    if(is_array($arCurrentUserGroups) && in_array(Option::get("ithive.ipr", "ipr_group"), $arCurrentUserGroups))
    {
        $arResult['ALLOW_EDIT_COMPETECE']=true;
        $arResult['ALLOW_EDIT_BUTTON'] = true;
    }
}
if(!$arResult['ALLOW_CONTROL_COMPETECE'])
{
    if(\CIBlockRights::UserHasRightTo($arParams['IBLOCK_ID'], $USER->GetID(), "element_edit"))
    {
        $arResult['ALLOW_CONTROL_COMPETECE']=true;
        $arResult['ALLOW_EDIT_BUTTON'] = true;
    }
    $arResult['ALLOW_CONTROL_COMPETECE'] = \CIBlockRights::UserHasRightTo($arParams['IBLOCK_ID'], $USER->GetID(), "element_edit");
}

if ($this->StartResultCache()) {
    $arSort = ["SORT" => "ASC", "NAME" => "ASC"];
    $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'GLOBAL_ACTIVE' => 'Y'];
    $arSelect = ['ID', 'NAME'];

    $sectionRes = CIBlockSection::GetList($arSort, $arFilter, true, $arSelect);
    while ($arRes = $sectionRes->GetNext()) {
        $arResult['CATEGORIES'][$arRes['ID']] = [
            'ID' => $arRes['ID'],
            'NAME' => $arRes['NAME']
        ];
    }

    $arSort = ["SORT" => "ASC", "NAME"=>"ASC"];
    $arFilter = [
        "IBLOCK_ID" => $arParams['IBLOCK_ID'],
        "ACTIVE_DATE" => "Y",
        "ACTIVE" => "Y",
        '!IBLOCK_SECTION_ID' => false
    ];
    $arSelect = ['ID', 'NAME', 'DETAIL_PAGE_URL', 'PROPERTY_ICON_CODE', 'PROPERTY_ICON_COLOR'];

    $arSectionGroups = array();
    $elementRes = CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);
    $elementResForSectionQuery = CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);

    while ($arRes = $elementResForSectionQuery->GetNext()){
        $arSectionGroups[] = $arRes["ID"];
    }

    $propertyCompetenceColorEnums = [];
    $resPropertyEnums = CIBlockPropertyEnum::GetList(
        [],
        ["IBLOCK_ID" => Option::get("ithive.ipr", "ipr_iblock_competenties"), "CODE" => "ICON_COLOR"]
    );
    while ($enum = $resPropertyEnums->fetch()) {
        $propertyCompetenceColorEnums[$enum["ID"]] = $enum;
    }

    $sections = CIBlockElement::GetElementGroups($arSectionGroups, true, ['ID', 'IBLOCK_ELEMENT_ID']);
    $arElementSection = [];
    while ($arRes = $sections->GetNext()) {
        $arElementSection[$arRes['IBLOCK_ELEMENT_ID']] = $arRes['ID'];
    }

    while ($arRes = $elementRes->GetNext()) {

        foreach ($arElementSection as $elementId => $sectionId){
            if ($elementId == $arRes['ID']) $arResult['COMPETENTIES'][$sectionId][] = Competency::getCompetenceStatusAndIcon($arRes, $propertyCompetenceColorEnums);;
        }
    }

    $assessmentInfo = Competency::applyAssessmentInfo($arResult['COMPETENTIES'], $arResult['USER']['ID']);
    $arResult['COMPETENTIES'] = $assessmentInfo['COMPETENTIES'];
    $arResult['HAS_ASSESSMENT_CARDS'] = $assessmentInfo['HAS_ASSESSMENT_CARDS'];
    $arResult['HAS_COMPLETE_STATUS'] = $assessmentInfo['HAS_COMPLETE_STATUS'];
    $arResult['COMPLETE_SCORES'] = $assessmentInfo['COMPLETE_SCORES'];

    $arFilter = ['IBLOCK_ID' => $arParams['IBLOCK_ID'], 'GLOBAL_ACTIVE' => 'Y'];
    $arSelect = ['ID', 'NAME', 'IBLOCK_SECTION_ID', 'UF_COLOR'];
    $dbSection = \CIBlockSection::GetList(
        Array(
            'LEFT_MARGIN' => 'ASC',
        ),
        array_merge(
            Array(
                'ACTIVE' => 'Y',
                'GLOBAL_ACTIVE' => 'Y'
            ),
            is_array($arFilter) ? $arFilter : Array()
        ),
        false,
        $arSelect
    );

    $arSections = [];
    while ($arSection = $dbSection->fetch()) {
        $arSections[$arSection['ID']] = $arSection;
    }

    $arLinks = [];
    foreach ($arSections as $id => &$section) {
        $parentId = $section['IBLOCK_SECTION_ID'];
        if ($parentId) {
            $arSections[$parentId]['CHILDS'][$id] = &$section;
        } else {
            $arLinks['CHILDS'][$id] = &$section;
        }
    }

    $arResult['CATEGORIES'] = $arLinks;

    $this->IncludeComponentTemplate();
}