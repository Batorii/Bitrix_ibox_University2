<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use \Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc; ?>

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
            <?php
            if ($_REQUEST['RATING'] === 'Y')
            {
                if ($arParams['SHOW_REVIEWS'] === 'Y') {
                    $APPLICATION->IncludeComponent(
                        'ithive:ipr.course.review.add',
                        '',
                        [
                            'COURSE_ID' => $arParams['COURSE_ID']
                        ]
                    );
                } else {
                    $APPLICATION->IncludeComponent(
                        "ithive:ipr.courses.rating",
                        "",
                        array(
                            'COURSE_ID' => ($arParams['COURSE_ID'])?$arParams['COURSE_ID']:$_REQUEST['COURSE_ID'],
                            'DETAIL'=>'Y',
                            'LABEL'=>Loc::getMessage("TITLE_RATING")
                        )
                    );
                }
            } else
            {
                $APPLICATION->IncludeComponent("bitrix:learning.course.detail", "", array(
                    "COURSE_ID" => $arParams["COURSE_ID"],
                    "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                    "SET_TITLE" => $arParams["SET_TITLE"],
                    "CACHE_TYPE" => "N",
                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                    "SHOW_REVIEWS" => $arParams["SHOW_REVIEWS"]
                ),
                    $component
                );
            } ?>
        </div>

        <?if (intval($arParams["COURSE_ID"]) > 0 && $_REQUEST['RATING']!=='Y'):?>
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
    </div>
</div>

<?if (Loader::includeModule("ithive.materialsrating")) {?>
    <?$APPLICATION->IncludeComponent(
        "ithive:materials.rating",
        "",
        Array(
            "BLOCK_TITLE" => Loc::getMessage('BLOCK_TITLE'),
            "OBJ_NAME" => "",
            "URL" => $arResult["FOLDER"].str_replace("#COURSE_ID#", $arParams["COURSE_ID"], $arResult["URL_TEMPLATES"]["course.detail"]),
            "OBJ_TYPE" => "course",
            "PLACEHOLDER" => Loc::getMessage('PLACEHOLDER'),
            "POPUP_TITLE" => Loc::getMessage('POPUP_TITLE'),
            "POSITIVE_BTN_TEXT" => Loc::getMessage('POSITIVE_BTN_TEXT'),
            "NEGATIVE_BTN_TEXT" => Loc::getMessage('NEGATIVE_BTN_TEXT'),
            "SUCCESS_MSG" => Loc::getMessage('SUCCESS_MSG'),
        )
    );?>
<?}?>
