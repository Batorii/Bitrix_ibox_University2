<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
GLOBAL $USER;
CJSCore::init("sidepanel");
if (!CModule::IncludeModule('ithive.ipr')) return;

$this->setFrameMode(true);

$APPLICATION->IncludeComponent(
    "ithive:ipr.list",
    "",
    Array(
        "USER_ID" => $arParams["USER_ID"],
        "COMPANY_COMPETENCY_SECTION_ID" => $arParams["COMPANY_COMPETENCY_SECTION_ID"],
        "COMPANY_COMPETENCY_POSITION_CODE" => $arParams["COMPANY_COMPETENCY_POSITION_CODE"],
    )
);
?>