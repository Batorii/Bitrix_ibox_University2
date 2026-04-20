<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
    die();
}
use \Bitrix\Main\Localization\Loc;
Loc::loadLanguageFile(__FILE__);

/** @var array $arParams */
/** @var array $arResult */
/** @var \Bitrix\UI\EntitySelector\Item $folder */
/** @var \Bitrix\UI\EntitySelector\Item $landing */

\Bitrix\Main\UI\Extension::load([
    'ui.entity-selector',
]);

$currentLesson = $arParams['LESSON_ID'] ?? null;
$Asset = \Bitrix\Main\Page\Asset::getInstance();
$Asset->addCss('/bitrix/js/ui/entity-selector/dist/entity-selector.bundle.css');
?>

<div class="ui-selector-dialog lessons">
    <div class="ui-selector-tabs">
        <div class="ui-selector-tab-contents">
            <div class="ui-selector-item select-lessons" id="lessons-selector">
                <?php foreach ($arResult['ITEMS'] as $index => $arItem): ?>
                    <?if($arItem["LESSON_ID"] != $currentLesson)
                        continue;
                    if($arItem["DEPTH_LEVEL"] === 1):
                        $name =  Loc::getMessage("LANDING_SELECTOR_IN_COURSE");
                        ?><div class="ui-selector-item-avatar" style="background-image: url('<?=$this->GetFolder()?>/images/icon-lesson.svg'); background-size: auto;"></div>
                    <?php else:?>
                        <?php foreach ($arResult['ITEMS'] as $arTempItem): ?>
                            <?if($arTempItem["LESSON_ID"] != $arItem["CHAPTER_ID"])
                                continue;
                            $name = $arTempItem["NAME"];
                            ?>
                        <?endforeach;?>
                        <div class="ui-selector-item-avatar" style="background-image: url('<?=$this->GetFolder()?>/images/icon-folder.svg'); background-size: auto;"></div>
                    <?endif;?>
                    <div class="ui-selector-item-titles" id="landing-selector-input"><?=$name?></div>
                <?endforeach;?>
                <i class="arrow"></i>
            </div>
            <div class="ui-selector-tab-content" id="lessons-data">
                <?php if (!empty($arResult['ITEMS'])): ?>
                <ul class="ui-selector-items ui-selector-item-box-selected">
                    <?php
                    $bracketLevel = 0;
                    $chapterTests = '';
                    ?>

                    <?php foreach ($arResult['ITEMS'] as $index => $arItem): ?>

                    <?php
                    if ($arItem['DEPTH_LEVEL'] <= $bracketLevel) {
                        $deltaLevel = $bracketLevel - $arItem['DEPTH_LEVEL'] + 1;
                        echo str_repeat("</ul></li>", $deltaLevel);
                        $bracketLevel -= $deltaLevel;
                    }
                    ?>

                    <?php // CHAPTER ?>
                    <?php if ($arItem['TYPE'] === 'CH'): ?>

                    <?php
                    $bracketLevel++;
                    ?>

                    <li class="ui-selector-item-box ui-selector-item-box-has-children ui-selector-item-box-open ui-selector-item-box-selected">
                        <div class="ui-selector-item">
                            <div class="ui-selector-item-avatar" style="background-image: url('<?=$this->GetFolder()?>/images/icon-folder.svg'); background-size: auto;"></div>
                            <div class="ui-selector-item-titles" onclick="BX.Controll.Learning.updateRelationLesson('<?=$currentLesson?>','<?=$arItem["ID"]?>','<?=$arParams['COURSE_ID']?>');" >
                                <?= $arItem['NAME'] ?>
                            </div>
                            <?php if($arItem["LESSON_ID"] == $currentLesson){?>
                                <div class="ui-selector-item-indicator"></div>
                            <?}?>
                        </div>
                        <ul class="ui-selector-item-children ui-selector-item-box-selected">

                            <?php // LESSON ?>
                            <?php elseif ($arItem["TYPE"] === 'LE'): ?>
                                <li class="ui-selector-item"  <?php if($arItem["LESSON_ID"] != $currentLesson){?>onclick="BX.Controll.Learning.updateRelationLesson('<?=$currentLesson?>','<?=$arItem["ID"]?>','<?=$arParams['COURSE_ID']?>');" <?}?>>
                                    <div class="ui-selector-item-avatar" style="background-image: url('<?=$this->GetFolder()?>/images/icon-lesson.svg'); background-size: auto;"></div>
                                    <div class="ui-selector-item-titles">
                                        <?= $arItem['NAME'] ?>
                                    </div>
                                    <?php if($arItem["LESSON_ID"] == $currentLesson){?>
                                        <div class="ui-selector-item-indicator"></div>
                                    <?}?>
                                </li>
                            <?php endif ?>
                            <?php endforeach ?>

                        </ul>
                        <?php else:?>
                            <div class="ui-selector-tab-stub">
                                <div class="ui-selector-tab-default-stub">
                                    <div class="ui-selector-tab-default-stub-titles">
                                        <div class="ui-selector-tab-default-stub-icon"></div>
                                        <div class="ui-selector-tab-default-stub-title"><?=Loc::getMessage("LANDING_SELECTOR_ERROR_1")?></div>
                                        <div class="ui-selector-tab-default-stub-subtitle"><?=Loc::getMessage("LANDING_SELECTOR_ERROR_2")?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
            </div>
        </div>
    </div>
    <div class="ui-selector-footer-container">
        <div class="ui-selector-footer" id="ui-selector-footer">
            <div class="ui-selector-footer-default">
                <a href="#"  data-slider-ignore-autobinding="true" class="ui-selector-footer-link ui-selector-footer-link-add" onclick="BX.Controll.Learning.updateRelationLesson('<?=$currentLesson?>',0,'<?=$arParams['COURSE_ID']?>');"><?=Loc::getMessage('LANDING_SELECTOR_ADD_PAGE')?></a>
            </div>
        </div>
    </div>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(function () {
        BX.Ithive.Course.Lesson.Link.Selector.init({
        });
    });
</script>

