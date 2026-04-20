<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Loader;
use \Bitrix\Main\Localization\Loc;
use \IPR\Controller\LearningLanding;

if(($siteID = LearningLanding::isLandingCourse($arResult["VARIABLES"]["COURSE_ID"]) && ($landinID = LearningLanding::isLandingCourse($arResult["VARIABLES"]["LESSON_ID"], 'LESSON_ID')))){
    \Bitrix\Landing\Site\Type::setScope(
        LearningLanding::SCOPE_CODE_COURSE
    );
    if($landingUrl = (new LearningLanding)->getPublicUrl($landinID)){
        LocalRedirect($landingUrl);
    }
}
?>

<div class="learn-work-table">
    <div class="learn-left-data">

        <?if (intval($arParams["COURSE_ID"]) > 0):?>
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
        <?endif?>
    </div>

    <div class="learn-right-data">

        <div class="learn-right-data-content">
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
                <?$APPLICATION->IncludeComponent("bitrix:learning.lesson.detail", "", Array(
                    "LESSON_ID"	=> $arResult["VARIABLES"]["LESSON_ID"],
                    "LESSON_PATH"	=> $arResult["VARIABLES"]["LESSON_PATH"],
                    "COURSE_ID"	=> $arParams["COURSE_ID"],
                    "SELF_TEST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.self"],
                    "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                    "SET_TITLE" => $arParams["SET_TITLE"],
                    "CACHE" => "N",
                    "PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER_PROFILE"],
                ),
                    $component
                );?>
            <? endif; ?>
        </div>


        <?if (intval($arParams["COURSE_ID"]) > 0):?>
            <?$APPLICATION->IncludeComponent("bitrix:learning.course.tree", "navigation", Array(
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
        <?if (Loader::includeModule("ithive.materialsrating")) {?>
            <?$APPLICATION->IncludeComponent(
                "ithive:materials.rating",
                "",
                Array(
                    "BLOCK_TITLE" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_BLOCK_TITLE'),
                    "OBJ_NAME" => "",
                    "URL" => $arResult["FOLDER"].str_replace("#LESSON_ID#", $arResult["VARIABLES"]["LESSON_ID"], $arResult["URL_TEMPLATES"]["lesson.detail"]),
                    "OBJ_TYPE" => "lesson",
                    "PLACEHOLDER" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_PLACEHOLDER'),
                    "POPUP_TITLE" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_POPUP_TITLE'),
                    "POSITIVE_BTN_TEXT" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_POSITIVE_BTN_TEXT'),
                    "NEGATIVE_BTN_TEXT" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_NEGATIVE_BTN_TEXT'),
                    "SUCCESS_MSG" => Loc::getMessage('INCLUDE_ITHIVEMATERIALSRATING_SUCCESS_MSG'),
                )
            );?>
        <?}?>
    </div>

</div>

