<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
CJSCore::Init(array("jquery"));
use Bitrix\Main\Localization\Loc;
use \IPR\Controller\LearningLanding;

if(($siteID = LearningLanding::isLandingCourse($arParams["COURSE_ID"]) && ($landinID = LearningLanding::isLandingCourse($arResult["VARIABLES"]["LESSON_ID"], 'LESSON_ID')))){
    ?>
    <div class="ui-alert ui-alert-danger">
        <span class="ui-alert-message"><?= Loc::getMessage("COURSE_ERROR_MESSAGE");?></span>
    </div>
    <?
}else{
    ?>
    <div class="learn-work-table">
        <div class="mobile-course-nav"><?=Loc::getMessage("COURSE_CONTENT");?></div>
        <div class="overlay"></div>
        <div class="learn-left-data learn-left-data-mobile" style="display:none;">
            <div class="close-container"><div class="close"></div></div>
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
            <? elseif (!isset($_REQUEST['LESSON_ID'])): ?>
                <?$APPLICATION->IncludeComponent("bitrix:learning.course.detail", "mobile", Array(
                    "COURSE_ID" => $arParams["COURSE_ID"],
                    "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                    "SET_TITLE" => $arParams["SET_TITLE"],
                    "CACHE_TYPE" => 'N',
                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                    "SHOW_REVIEWS" => $arParams["SHOW_REVIEWS"]
                ),
                    $component
                );?>
            <? else: ?>
                <?$APPLICATION->IncludeComponent("bitrix:learning.lesson.detail", "mobile", Array(
                    "LESSON_ID"	=> $arResult["VARIABLES"]["LESSON_ID"],
                    "LESSON_PATH"	=> $arResult["VARIABLES"]["LESSON_PATH"],
                    "COURSE_ID"	=> $arParams["COURSE_ID"],
                    "SELF_TEST_TEMPLATE"	=> $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["test.self"],
                    "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
                    "SET_TITLE" => $arParams["SET_TITLE"],
                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                    "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                    "PATH_TO_USER_PROFILE" => $arParams["PATH_TO_USER_PROFILE"],
                ),
                    $component
                );?>
            <? endif ?>

            <?php
            if ($_REQUEST['RATING'] === 'Y')
            {
                if ($arParams['SHOW_REVIEWS'] === 'Y') {
                    ?>
                    <script>
                        window.location = '/mobile/university/learning/course_review_add.php?COURSE_ID=<?=$arParams['COURSE_ID']?>'
                    </script>
                    <?
                } else {
                    $APPLICATION->IncludeComponent(
                        "ithive:ipr.courses.rating",
                        "",
                        array(
                            'COURSE_ID' => $_REQUEST['COURSE_ID'],
                            'DETAIL'=>'Y',
                            'LABEL'=>Loc::getMessage("TITLE_RATING")
                        )
                    );
                }
            }?>

        </div>
    </div>


    <?php if ((int)$arParams["COURSE_ID"] > 0 && $_REQUEST['RATING'] !== 'Y'): ?>
        <br/><br/>
        <?php
        $APPLICATION->IncludeComponent("bitrix:learning.course.tree", "mobile-navigation", [
            "COURSE_ID" => $arParams["COURSE_ID"],
            "COURSE_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["course.detail"],
            "CHAPTER_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["chapter.detail"],
            "LESSON_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["lesson.detail"],
            "SELF_TEST_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test.self"],
            "TESTS_LIST_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test.list"],
            "TEST_DETAIL_TEMPLATE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["test"],
            "CHECK_PERMISSIONS" => $arParams["CHECK_PERMISSIONS"],
            'LEARNING_GROUP_ACTIVE_FROM' => $arResult['LEARNING_GROUP_ACTIVE_FROM'],
            'LEARNING_GROUP_ACTIVE_TO' => $arResult['LEARNING_GROUP_ACTIVE_TO'],
            'LEARNING_GROUP_CHAPTERS_ACTIVE_FROM' => $arResult['LEARNING_GROUP_CHAPTERS_ACTIVE_FROM'],
            "SET_TITLE" => "N",
        ],
            $component
        );
        ?>
    <?php endif;?>

<?}?>