<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="learn-work-table">
	<div class="learn-left-data">
		<?$APPLICATION->IncludeComponent("bitrix:learning.course.tree", "", Array(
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
            <?$APPLICATION->IncludeComponent("bitrix:learning.test.self", "", Array(
                "LESSON_ID" => $arResult["VARIABLES"]["SELF_TEST_ID"],
                "COURSE_ID"	=> $arParams["COURSE_ID"],
                "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                "SET_TITLE" => $arParams["SET_TITLE"],
                "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                "CACHE_TIME" => $arParams["CACHE_TIME"]
                ),
                $component
            );?>
        </div>
		<?
        $APPLICATION->IncludeComponent("bitrix:learning.course.tree", "navigation", array(
            "COURSE_ID" => $arParams["COURSE_ID"],
            "COURSE_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["course.detail"],
            "CHAPTER_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["chapter.detail"],
            "LESSON_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["lesson.detail"],
            "SELF_TEST_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test.self"],
            "TESTS_LIST_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test.list"],
            "TEST_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test"],
            "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
            "SET_TITLE" => "N",
        ),
            $component
        );
        ?>
	</div>

</div>

