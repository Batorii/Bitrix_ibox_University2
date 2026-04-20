<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Loader;?>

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
                    "SET_TITLE"	=> $arParams["SET_TITLE"],
                    'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
                    'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
                    'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM']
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
                    <?$APPLICATION->IncludeComponent("bitrix:learning.chapter.detail", "", Array(
                        "CHAPTER_ID"	=> $arResult["VARIABLES"]["CHAPTER_ID"],
                        "COURSE_ID"	=> $arParams["COURSE_ID"],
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
                    'LEARNING_GROUP_ACTIVE_FROM'          => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
                    'LEARNING_GROUP_ACTIVE_TO'            => $arResult['LEARNING_GROUP_ACTIVE_TO'],
                    'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
                    "CHECK_PERMISSIONS"	=> $arParams["CHECK_PERMISSIONS"],
                    "SET_TITLE" => "N",
                ),
                    $component
                );?>

            <?endif?>
            <script src="/bitrix/js/main/rating.js"></script>
            <?if (Loader::includeModule("ithive.materialsrating")) {?>
                <?$APPLICATION->IncludeComponent(
                    "ithive:materials.rating",
                    "",
                    Array(
                        "BLOCK_TITLE" => "Оцените полезна ли была данная глава",
                        "OBJ_NAME" => "",
                        "URL" => $arResult["FOLDER"].str_replace("#CHAPTER_ID#", $arResult["VARIABLES"]["CHAPTER_ID"], $arResult["URL_TEMPLATES"]["chapter.detail"]),
                        "OBJ_TYPE" => "chapter",
                        "PLACEHOLDER" => "пожалуйста, сообщите почему данная глава не была вам полезна",
                        "POPUP_TITLE" => "Оставьте ваш комментарий",
                        "POSITIVE_BTN_TEXT" => "Спасибо, помогло!",
                        "NEGATIVE_BTN_TEXT" => "Не помогло",
                        "SUCCESS_MSG" => "Спасибо, ваша оценка поможет сделать наши курсы лучше!"
                    )
                );?>
            <?}?>
        </div>

</div>


