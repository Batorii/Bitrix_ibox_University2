<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
CJSCore::Init(array("jquery"));
use Bitrix\Main\Localization\Loc;
?>
<div class="mobile-course-nav"><?=Loc::getMessage("COURSE_CONTENT");?></div>
<div class="overlay"></div>
<div class="learn-left-data learn-left-data-mobile" style="display:none;">
    <div class="close-container"><div class="close"></div></div>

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
<table class="learn-work-table">
<tr>

	<td class="learn-right-data" valign="top">

		<?$APPLICATION->IncludeComponent("bitrix:learning.test.list", "mobile", Array(
			"COURSE_ID"	=>$arParams["COURSE_ID"],
			"TEST_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test"],
			"CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
			"SET_TITLE" => $arParams["SET_TITLE"],
			"TESTS_PER_PAGE"	=> $arParams["TESTS_PER_PAGE"],
			),
			$component
		);?>


	</td>

</tr>
</table>

<?if (intval($arParams["COURSE_ID"]) > 0):?>
    <br /><br />
    <?$APPLICATION->IncludeComponent("bitrix:learning.course.tree", "mobile-navigation", Array(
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
        "SET_TITLE" => "N",
    ),
        $component
    );?>
<?endif?>
