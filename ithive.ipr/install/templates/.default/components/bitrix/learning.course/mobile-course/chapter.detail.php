<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
CJSCore::Init(array("jquery"));
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addCss('/bitrix/templates/.default/components/bitrix/learning.course.detail/mobile/style.css');
Asset::getInstance()->addCss('/bitrix/templates/.default/components/bitrix/learning.course.tree/mobile-navigation/style.css');
?>
<div class="mobile-course-nav"><?=Loc::getMessage("COURSE_CONTENT");?></div>
<div class="overlay"></div>
<div class="learn-left-data" style="display:none;">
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

        <? if (isset($_REQUEST['CUSTOM_TESTS_LIST']) && $_REQUEST['CUSTOM_TESTS_LIST'] === 'Y'):?>
            <?$APPLICATION->IncludeComponent("bitrix:learning.test.list", "", Array(
                "COURSE_ID"	=>$arParams["COURSE_ID"],
                "TEST_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test"],
                "CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
                "SET_TITLE" => $arParams["SET_TITLE"],
                "TESTS_PER_PAGE"	=> $arParams["TESTS_PER_PAGE"],
            ),
                $component
            );?>
        <? else: ?>
            <?$APPLICATION->IncludeComponent("bitrix:learning.chapter.detail", "mobile", Array(
                "CHAPTER_ID"	=> $arResult["VARIABLES"]["CHAPTER_ID"],
                "COURSE_ID"	=> $arParams["COURSE_ID"],
                "COURSE_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["course.detail"],
                "CHAPTER_DETAIL_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["chapter.detail"],
                "LESSON_DETAIL_TEMPLATE"	=>$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["lesson.detail"],
                "SELF_TEST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.self"],
                "DETAIL_TEST_TEMPLATE" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test"],
                "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                "SET_TITLE" => $arParams["SET_TITLE"],
                "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                "CACHE_TIME" => $arParams["CACHE_TIME"],
                "PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER_PROFILE"]
                ),
                $component
            );?>
        <? endif; ?>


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
        'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
        'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
        'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
        "CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
        "SET_TITLE" => "N",
    ),
        $component
    );?>

<?endif?>
