<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) {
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
/** @var CBitrixComponent $component */

?>

<div class="learn-work-table">
	<div class="learn-left-data">

        <?php $APPLICATION->IncludeComponent("bitrix:learning.course.tree", "", Array(
			"COURSE_ID"	=> $arParams["COURSE_ID"],
			"COURSE_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["course.detail"],
			"CHAPTER_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["chapter.detail"],
			"LESSON_DETAIL_TEMPLATE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["lesson.detail"],
			"SELF_TEST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.self"],
			"TESTS_LIST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.list"],
			"TEST_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test"],
			"CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
			'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
			'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
			'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
			"SET_TITLE"	=> $arParams["SET_TITLE"]
			),
			$component
		);?>


	</div>

	<div class="learn-right-data">
	    <div class="learn-right-data-content">
            <?php $APPLICATION->IncludeComponent("bitrix:learning.test", "", Array(
                "TEST_ID" => $arResult["VARIABLES"]["TEST_ID"],
                "COURSE_ID"	=> $arParams["COURSE_ID"],
                "GRADEBOOK_TEMPLATE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["gradebook"],
                "PAGE_WINDOW" => $arParams["PAGE_WINDOW"],
                "SHOW_TIME_LIMIT" => $arParams["SHOW_TIME_LIMIT"],
                "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                "SET_TITLE" => "N",
                "PAGE_NUMBER_VARIABLE" => $arParams["PAGE_NUMBER_VARIABLE"],
                ),
                $component
            );?>
        </div>

        <?php if (intval($arParams["COURSE_ID"]) > 0):?>
            <?php $APPLICATION->IncludeComponent("bitrix:learning.course.tree", "navigation", Array(
                "COURSE_ID"	=> $arParams["COURSE_ID"],
                "COURSE_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["course.detail"],
                "CHAPTER_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["chapter.detail"],
                "LESSON_DETAIL_TEMPLATE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["lesson.detail"],
                "SELF_TEST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.self"],
                "TESTS_LIST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.list"],
                "TEST_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test"],
                'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
                'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
                'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
                "CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
                "SET_TITLE" => "N",
            ),
                $component
            );?>
        <?php endif?>

	</div>

</div>

