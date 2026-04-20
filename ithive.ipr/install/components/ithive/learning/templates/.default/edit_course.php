<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
$this->setFrameMode(true);
$APPLICATION->IncludeComponent(
    'bitrix:ui.sidepanel.wrapper',
    '',
    [
        'POPUP_COMPONENT_NAME' => 'ithive:learning.course.form',
        "POPUP_COMPONENT_TEMPLATE_NAME" => ".default",
        "USE_UI_TOOLBAR" => "Y",
        "USE_PADDING" => false,
        "PAGE_MODE" => false,
        'PAGE_MODE_OFF_BACK_URL' => "/university/learning/",
        'POPUP_COMPONENT_PARAMS' => [
            "SEF_MODE" => "Y",
            "SEF_URL_TEMPLATES" => $arResult["URL_TEMPLATES"],
            "COMPONENT_ID" => $arResult["COMPONENT_ID"],
            "SEF_FOLDER" => $arParams["SEF_FOLDER"],
            "ID" => $arResult["VARIABLES"]["ID"],
        ],
        'POPUP_COMPONENT_PARENT' => $component,
    ]
);
?>