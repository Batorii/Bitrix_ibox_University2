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
use Bitrix\Main\Config\Option;

$APPLICATION->IncludeComponent(
    "bitrix:learning.course",
    "course",
    array(
        "SEF_MODE" => "N",
        "COURSE_ID" => $arResult["VARIABLES"]["COURSE_ID"],
        "CHECK_PERMISSIONS" => "Y",
        "PAGE_WINDOW" => "10",
        "SHOW_TIME_LIMIT" => "Y",
        "PAGE_NUMBER_VARIABLE" => "PAGE",
        "TESTS_PER_PAGE" => "20",
        "SET_TITLE" => "Y",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "3600",
        "COURSE_DETAIL_TEMPLATE" => "course/#COURSE_ID#/?INDEX=Y",
        "TESTS_LIST_TEMPLATE" => "course/#COURSE_ID#/?TEST_LIST=Y",
        "PATH_TO_USER_PROFILE" => "/company/personal/user/#user_id#/",
        "COMPONENT_TEMPLATE" => "course",
        "SHOW_REVIEWS" => Option::get('ithive.ipr', 'show_reviews'),
        "VARIABLE_ALIASES" => array(
            "COURSE_ID" => "COURSE_ID",
            "INDEX" => "INDEX",
            "LESSON_ID" => "LESSON_ID",
            "CHAPTER_ID" => "CHAPTER_ID",
            "SELF_TEST_ID" => "SELF_TEST_ID",
            "TEST_ID" => "TEST_ID",
            "TYPE" => "TYPE",
            "TEST_LIST" => "TEST_LIST",
            "GRADEBOOK" => "GRADEBOOK",
            "FOR_TEST_ID" => "FOR_TEST_ID",
        )
    ),
    false
);
?>