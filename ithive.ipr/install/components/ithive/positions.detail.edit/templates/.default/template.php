<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\UI\Extension;
use Bitrix\Main\UI\FileInput;
use Bitrix\Main\Localization\Loc;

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

$APPLICATION->ShowHead();
Extension::load([
    'ui',
    'ui.buttons',
    'ui.common',
    'ui.hint',
    'ui.forms',
    'ui.entity-selector'
]);
if ($arParams['ID']) {
    $APPLICATION->SetTitle(Loc::getMessage('EDIT_PROFILE', ['#PROFILE_TITLE#' => $arResult['POSITION']['NAME']]));
} else {
    $APPLICATION->SetTitle(Loc::getMessage('CREATE_PROFILE'));
}

?>

<div id="<?=$arResult['COMMON_NODE_ID']?>" class="ipr_position_detail_edit">

    <form action="" method="post" id="position_form" name="ipr-form-add-program">

        <div class="ipr_block">

            <div class="ipr_block__left">

                <input type="hidden" name="ID" value="<?=$arParams['ID']?>">
                <input type="hidden" name="IBLOCK_ID" value="<?=$arParams['IBLOCK_ID']?>">

                <label for="NAME">
                    <div class="label_title block_additional__label">
                        <?=Loc::getMessage('TITLE')?>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100" data-error-id="NAME">
                        <input
                            type="text"
                            class="ui-ctl-element"
                            name="NAME"
                            value="<?=$arResult['POSITION']['NAME'] ? : ''?>"
                        >
                    </div>
                </label>

                <label for="IBLOCK_SECTION">
                    <div class="label_title block_additional__label ipr_position_edit_title">
                        <?=Loc::getMessage('SECTION')?>
                        <div class="ipr_edit_tip__icon">
                        <span data-hint="<?= Loc::getMessage('SECTION_HINT')?>" data-hint-html="" class="ui-hint ipr_edit_hint">
                            <span class="ui-hint-icon"></span>
                        </span>
                        </div>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100" data-error-id="IBLOCK_SECTION">
                        <input type="hidden" name="IBLOCK_SECTION[]" value="">
                        <div id="IBLOCK_SECTION" class="ipr_tag_selector"></div>
                    </div>
                </label>

                <label for="DETAIL_TEXT">
                    <div class="label_title block_additional__label">
                        <?=Loc::getMessage('DESCRIPTION')?>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <div class="ui-ctl ui-ctl-textarea ipr_textarea">
                            <textarea name="DETAIL_TEXT" class="ui-ctl-element"><?=$arResult['POSITION']['~DETAIL_TEXT'] ? : ''?></textarea>
                        </div>
                    </div>
                </label>

                <label for="DETAIL_PICTURE">
                    <div class="label_title block_additional__label">
                        <?=Loc::getMessage('PICTURE')?>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                    <?=
                        FileInput::createInstance([
                            'id' => 'DETAIL_PICTURE',
                            'name' => 'DETAIL_PICTURE',
                            'description' => false,
                            'upload' => true,
                            'allowUpload' => 'I',
                            'medialib' => true,
                            'fileDialog' => true,
                            'cloud' => true,
                            'delete' => true,
                            'maxCount' => 1
                        ])->show($arResult['POSITION']['DETAIL_PICTURE']);
                    ?>
                    </div>
                </label>

                <label for="PROPERTY_LEVEL">
                    <div class="label_title block_additional__label ipr_position_edit_title">
                        <?=Loc::getMessage('LEVEL')?>
                        <div class="ipr_edit_tip__icon">
                        <span data-hint="<?= Loc::getMessage('LEVELS_HINT')?>" data-hint-html="" class="ui-hint ipr_edit_hint">
                            <span class="ui-hint-icon"></span>
                        </span>
                        </div>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input type="hidden" name="PROPERTY_LEVEL" value="">
                        <div id="PROPERTY_LEVEL" name="PROPERTY_LEVEL" class="ipr_tag_selector"></div>
                    </div>
                </label>

                <label for="PROPERTY_LEVELUP">
                    <div class="label_title block_additional__label ipr_position_edit_title">
                        <?=Loc::getMessage('GROW_PATHS')?>
                        <div class="ipr_edit_tip__icon">
                        <span data-hint="<?= Loc::getMessage('GROW_PATHS_HINT')?>" data-hint-html="" class="ui-hint ipr_edit_hint">
                            <span class="ui-hint-icon"></span>
                        </span>
                        </div>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input type="hidden" name="PROPERTY_LEVELUP[]" value="">
                        <div id="PROPERTY_LEVELUP" name="PROPERTY_LEVELUP" class="ipr_tag_selector"></div>
                    </div>
                </label>

                <label for="PROPERTY_LEVELUP_HOR">
                    <div class="label_title block_additional__label ipr_position_edit_title">
                        <?=Loc::getMessage('GROW_PATHS_HOR')?>
                        <div class="ipr_edit_tip__icon">
                        <span data-hint="<?= Loc::getMessage('GROW_PATHS_HOR_HINT')?>" data-hint-html="" class="ui-hint ipr_edit_hint">
                            <span class="ui-hint-icon"></span>
                        </span>
                        </div>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input type="hidden" name="PROPERTY_LEVELUP_HOR[]" value="">
                        <div id="PROPERTY_LEVELUP_HOR" name="PROPERTY_LEVELUP_HOR" class="ipr_tag_selector"></div>
                    </div>
                </label>

            </div>

            <div class="ipr_block__right">
                <?php
                $APPLICATION->IncludeComponent(
                    'ithive:competence.list',
                    'position',
                    [
                        'POSITION' => $arResult['POSITION'],
                        'ADDITIONAL_MODULES' => $arResult['ADDITIONAL_MODULES']
                    ]
                )
                ?>
            </div>

        </div>

        <div class="ipr-footer-fixed" id="position_edit_buttons">
            <div class="tasks-form-footer-container buttons_container">
                <button type="button"
                        id="ipr-submit-create"
                        class="ui-btn ui-btn-primary"
                        onclick="BX['Ithive'].IPR.Positions.Detail.Edit.savePosition()">
                    <?= Loc::getmessage('SAVE') ?>
                </button>
                <button type="button"
                        id="ipr-cancel"
                        class="ui-btn ui-btn-link"
                        onclick="BX.SidePanel.Instance.close();">
                    <?= Loc::getmessage('CANCEL') ?>
                </button>
            </div>

            <div class="error_list display_none" id="position_edit_errors"></div>

        </div>

    </form>

</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.ready(() => {
        BX.message(<?=CUtil::PhpToJSObject($messages)?>);
        BX.ready(
            function () {
                BX['Ithive'].IPR.Positions.Detail.Edit.init({
                    componentName: '<?=$this->getComponent()->getName()?>',
                    additionalModules: <?=CUtil::PhpToJSObject($arResult['ADDITIONAL_MODULES'])?>,
                    container: BX('<?=$arResult['COMMON_NODE_ID']?>'),
                    form: BX('position_form'),
                    competenceListContainer: BX('competence_list'),
                    saveButton: BX('ipr-submit-create'),
                    errorsNode: BX('position_edit_errors'),
                    maxIndicatorPoint: <?=$arResult['INDICATOR_MAX_POINT']?>,
                    positionIblockId: <?=$arParams['IBLOCK_ID']?>,
                    positionLevels: <?=CUtil::PhpToJSObject($arResult['POSITION_LEVELS_ALL_JS'])?>,
                    positionsSelectedLevel: <?=CUtil::PhpToJSObject($arResult['POSITION_LEVELS_SELECTED_JS'])?>,
                    positionSectionListSelected: <?=CUtil::PhpToJSObject($arResult['POSITION_SECTIONS_SELECTED_JS'])?>,
                    positionGrowPathsListSelected: <?=CUtil::PhpToJSObject($arResult['POSITION_ELEMENTS_SELECTED_JS'])?>,
                    positionHorGrowPathsListSelected: <?=CUtil::PhpToJSObject($arResult['POSITION_ELEMENTS_HOR_SELECTED_JS'])?>
                });
            }
        );
    });
</script>
