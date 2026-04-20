<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Localization\Loc;
/** @var array $arResult */
/** @var array $arParams */
?>
<?php if (!empty($arResult["COURSE"])):?>

    <div class="block_courses common">

        <div class="common_item">
            <div class="common_item__icon chapter"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_CHAPTERS") ?>
            </div>
            <div class="common_item__value">
                <?=$arResult["CHAPTER_COUNT"]?>
            </div>
        </div>

        <div class="common_item">
            <div class="common_item__icon lesson"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_LESSONS") ?>
            </div>
            <div class="common_item__value">
                <?=$arResult["LESSONS_COUNT"]?>
            </div>
        </div>

        <div class="common_item">
            <div class="common_item__icon test"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_TESTS") ?>
            </div>
            <div class="common_item__value">
                <?=$arResult["TESTS_COUNT"] ?>
            </div>
        </div>

        <?php if (!empty($arResult["COURSE_TIME"])): ?>
        <div class="common_item">
            <div class="common_item__icon time"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_TIME") ?>
            </div>
            <div class="common_item__value">
                <?=$arResult["COURSE_TIME"]?>
            </div>
        </div>
        <?php endif; ?>

        <div class="common_item">
            <div class="common_item__icon ratting"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_RATTING") ?>
            </div>
            <div class="common_item__value">
                <?=$arResult['RATTING']['AVERAGE']?>
                (<?=$arResult['RATTING']['COUNT']?> <?=$arResult['RATTING']['RATTING_COUNT_WORD']?>)
            </div>
        </div>

        <?php if ($arParams['SHOW_REVIEWS']): ?>
        <div class="common_item">
            <div class="common_item__icon review"></div>
            <div class="common_item__title">
                <?= Loc::getMessage("DETAIL_COURSE_REVIEWS") ?>
            </div>
            <a href="javascript:BX.scrollToNode(BX(`course_reviews`))">
            <div class="common_item__value">
                <?=$arResult["REVIEWS_COUNT"]?>
            </div>
            </a>
        </div>
        <?php endif; ?>

    </div>

    <div class="block_courses content">
        <div class="content_description">

            <?=$arResult['COURSE']['~DETAIL_TEXT']?>

            <?php if (!empty($arResult['COURSE_PROPERTY']['UF_CATEGORY'])): ?>
                <p class="title">
                    <?=Loc::getMessage('CATEGORIES')?>
                </p>
                <ul>
                <?php foreach ($arResult['COURSE_PROPERTY']['UF_CATEGORY'] as $categoryId): ?>
                    <li><?= $arResult['CATEGORIES'][$categoryId]['VALUE'] ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($arResult["COMPETENCIES"])): ?>
                <p class="title">
                    <?=Loc::getMessage('REQUIRED_COURSE_COMPETENCES')?>
                </p>
                <ul>
                <?php foreach ($arResult['COMPETENCIES'] as $competency): ?>
                    <li class="link"><?= $competency['LINK'] ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($arResult['PROGRAM_TEMPLATES'])): ?>
                <p class="title">
                    <?=Loc::getMessage('PROGRAMS')?>
                </p>
                <ul>
                <?php foreach ($arResult['PROGRAM_TEMPLATES'] as $program): ?>
                    <li><?= $program['NAME'] ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (isset($arResult["COURSE_PROPERTY"]["UF_ITHIVE_IPR_COURSE_TAGS"])): ?>
                <?php
                $arTags = explode(",", $arResult["COURSE_PROPERTY"]["UF_ITHIVE_IPR_COURSE_TAGS"]);
                ?>
                <?php if (!empty($arTags)): ?>
                <p class="title">
                    <?=Loc::getMessage('TAGS')?>
                </p>
                <div class="tags">
                <?php foreach ($arTags as $tag): ?>
                    <div class="item">#<?= $tag ?></div>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>

<?php endif?>
<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['COURSE']['NAME']?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Loc::getmessage("COURSES")?>');
    BXMobileApp.UI.Page.TopBar.title.show();
</script>
