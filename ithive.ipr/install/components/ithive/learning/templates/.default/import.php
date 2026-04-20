<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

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
/** @var CBitrixComponent $component */ ?>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:ui.sidepanel.wrapper",
    "",
    array(
        "POPUP_COMPONENT_NAME" => "ithive:learning.course.export.import",
        "POPUP_COMPONENT_TEMPLATE_NAME" => "import",
        "POPUP_COMPONENT_PARAMS" => [
            "SEF_MODE" => "Y",
            "SEF_URL_TEMPLATES" => $arResult["URL_TEMPLATES"],
            "COMPONENT_ID" => $arResult["COMPONENT_ID"],
            "SEF_FOLDER" => $arParams["SEF_FOLDER"],
        ],
        "PAGE_MODE" => false,
        "USE_PADDING" => false,
        "RELOAD_PAGE_AFTER_SAVE" => true,
    ),
    $component
);