<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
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

use Bitrix\Main\Localization\Loc;

Loc::loadMessages($_SERVER['DOCUMENT_ROOT'].'/bitrix/templates/.default/components/bitrix/learning.course.detail/mobile/template.php');

?>

<div class="ithive__learning_chapter_detail">
<?php if (!empty($arResult["CHAPTER"])): ?>

    <div class="block_courses common">

        <div class="common_item">
            <div class="common_item__icon chapter"></div>
            <div class="common_item__title">
                <?= Loc::getMessage('DETAIL_COURSE_CHAPTERS') ?>
            </div>
            <div class="common_item__value">
                <?=$arResult['CHAPTER_COUNT']?>
            </div>
        </div>

        <div class="common_item">
            <div class="common_item__icon lesson"></div>
            <div class="common_item__title">
                <?= Loc::getMessage('DETAIL_COURSE_LESSONS') ?>
            </div>
            <div class="common_item__value">
                <?=$arResult['LESSON_COUNT'] ?>
            </div>
        </div>

    </div>

    <?php if ($arResult["CHAPTER"]["DETAIL_PICTURE_ARRAY"] !== false): ?>
    <div
        class="picture"
        style="background: 100% no-repeat url('<?=$arResult["CHAPTER"]["DETAIL_PICTURE_ARRAY"]['SRC']?>'); background-size: 100% 100%"
    >
    </div>
    <?php endif; ?>

    <div class="block_courses content">

        <?php if (strlen($arResult["CHAPTER"]["DETAIL_TEXT"]) > 0): ?>
            <div class="text"><?= $arResult["CHAPTER"]["DETAIL_TEXT"] ?></div>
        <?php endif; ?>

        <?php if (!empty($arResult["CONTENTS"])): ?>
        <div class="section"><?php echo Loc::getMessage("LEARNING_CHAPTER_CONTENTS"); ?>:</div>
            <?php foreach ($arResult["CONTENTS"] as $arContent): ?>
                <?= str_repeat("<ul>", $arContent["DEPTH_LEVEL"]); ?>
                <li><a href="<?= $arContent["URL"] ?>"><?= $arContent["NAME"] ?></a></li>
                <?= str_repeat("</ul>", $arContent["DEPTH_LEVEL"]); ?>
            <?php endforeach ?>
        <?php endif ?>

        <?php if ($arResult["CHAPTER"]["SELF_TEST_EXISTS"]): ?>
            <div
                title="<?=Loc::getMessage("LEARNING_PASS_SELF_TEST") ?>"
                class="self_test"
            >
                <div class="self_test_icon"></div>
                <div class="self_test_link">
                    <a
                        href="<?= $arResult["CHAPTER"]["SELF_TEST_URL"] ?>"><?= Loc::getMessage("LEARNING_PASS_SELF_TEST") ?>
                    </a>
                </div>
            </div>
        <?php endif ?>

    </div>

    <div class="ithive_mobile_navigation_container additional_navigation">
        <div class="content">
            <a href="<?=$arParams['COURSE_DETAIL_TEMPLATE']?>">
                <div class="navigation">
                    <div class="next">
                        <div class="icon course-detail"></div>
                        <div class="description">
                            <div class="name">
                                <?= Loc::getMessage('LEARNING_COURSE_DESCRIPTION') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

<?php endif ?>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script type="text/javascript">
    BX.ready(function (){
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.Ithive.IPR.Learning.Chapter.Detail.init({
            courseName: '<?=$arResult['COURSE']['NAME']?>',
            chapterName: '<?=$arResult['CHAPTER']['NAME']?>',
        });
    });
</script>
