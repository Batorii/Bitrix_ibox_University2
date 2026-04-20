<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc;
/** @var array $arResult */
/** @var array $arParams */
?>
<?php if (empty($arResult["COURSE"])) {
    die();
}

$topPanel = '
<div class="course-detail-top-panel">

    <div class="data-item">
        <div class="icon chapter"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_CHAPTERS").'</div>
        <div class="item-value">'.$arResult["CHAPTER_COUNT"].'</div>
    </div>

    <div class="data-item">
        <div class="icon lesson"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_LESSONS").'</div>
        <div class="item-value">'.$arResult["LESSONS_COUNT"].'</div>
    </div>

    <div class="data-item">
        <div class="icon test"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_TESTS").'</div>
        <div class="item-value">'.$arResult["TESTS_COUNT"].'</div>
    </div>
';

// Add time
if (!empty($arResult["COURSE_TIME"])) {
    $topPanel = $topPanel . '
    <div class="data-item">
        <div class="icon time"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_TIME").'</div>
        <div class="item-value">'.$arResult["COURSE_TIME"].'</div>
    </div>
    ';
}

$topPanel = $topPanel . '
    <div class="data-item">
        <div class="icon ratting"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_RATTING").'</div>
        <div class="item-value">
            '.$arResult["RATTING"]["AVERAGE"].'
            ('.$arResult["RATTING"]["COUNT"].' '.$arResult["RATTING"]["RATTING_COUNT_WORD"].')
        </div>
    </div>
';

// Add review
if ($arParams['SHOW_REVIEWS']) {
    $topPanel = $topPanel . '
    <div class="data-item">
        <div class="icon review"></div>
        <div class="item-name">'.Loc::getMessage("DETAIL_COURSE_REVIEWS").'</div>
        <a href="javascript:BX.scrollToNode(BX(`course_reviews`))">
        <div class="item-value">'.$arResult["REVIEWS_COUNT"].'</div>
        </a>
    </div>
    ';
}
$topPanel = $topPanel . '
</div>   
';

?>

<div class="course-detail-content">

    <?php
    if ($arResult["COURSE_TIME"]) {
        echo $topPanel;
    }
    ?>

    <div class="course-detail-props-block-wrapper">
        <div class="course-detail-props-block">

            <?php
            if (!$arResult["COURSE_TIME"]) {
                echo $topPanel;
            }
            ?>

            <?php
            if (!empty($arResult["COURSE"]["PREVIEW_TEXT"])): ?>
                <div class="announcement">
                    <?= $arResult["COURSE"]["PREVIEW_TEXT"] ?>
                </div>
            <?php endif; ?>

            <?php
            if (!empty($arResult["COURSE_PROPERTY"]["UF_CATEGORY"])) { ?>
                <div class="categories">
                    <?= Loc::getMessage("DETAIL_COURSE_CATEGORIES") ?>
                    <ul>
                        <?php foreach ($arResult["COURSE_PROPERTY"]["UF_CATEGORY"] as $categoryId) { ?>
                            <li class="category-item"><?= $arResult["CATEGORIES"][$categoryId]["VALUE"] ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <?php if (!empty($arResult["COMPETENCIES"])) { ?>
                <div class="competencies">
                    <?= Loc::getMessage("DETAIL_COURSE_COMPETENCIES") ?>
                    <ul>
                        <?php foreach ($arResult["COMPETENCIES"] as $competency) { ?>
                            <li><?= $competency["LINK"] ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <?php if (!empty($arResult["PROGRAMM_REMPLATES"])) { ?>
                <div class="programs">
                    <div class="title"><?= Loc::getMessage("DETAIL_COURSE_PROGRAMS") ?></div>
                    <ul>
                        <?php foreach ($arResult["PROGRAMM_REMPLATES"] as $programm) { ?>
                            <li><?= $programm["NAME"] ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <?php
            if (isset($arResult["COURSE_PROPERTY"]["UF_ITHIVE_IPR_COURSE_TAGS"])) {
                $arTags = explode(",", $arResult["COURSE_PROPERTY"]["UF_ITHIVE_IPR_COURSE_TAGS"]);
                if (!empty($arTags)) {
                    ?>
                    <div class="wrapper-tags">
                        <div class="title"><?= Loc::getMessage("DETAIL_COURSE_TAGS") ?></div>
                        <div class="tags">
                            <?php foreach ($arTags as $tag) {
                                $tag = trim($tag);
                                ?>
                                <div class="item">#<?= $tag ?></div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
        <?php if ($arResult["COURSE"]["PREVIEW_PICTURE_ARRAY"]["SRC"]) { ?>
            <div class="
                course-detail-picture
                <?=!empty($arResult["COURSE_TIME"]) ? ' course-detail-picture-mt10' : ''?>
            "><img src="<?= $arResult["COURSE"]["PREVIEW_PICTURE_ARRAY"]["SRC"] ?>" width="350"/></div>
        <?php } ?>
    </div>
    <?php if (isset($arResult["COURSE"]["~DETAIL_TEXT"])) { ?>
        <div class="content-wrapper">
            <?= $arResult["COURSE"]["~DETAIL_TEXT"] ?>
        </div>
    <?php } ?>
</div>
