<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var TYPE_NAME $APPLICATION */

/** @var TYPE_NAME $templateFolder */

use \Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use \Bitrix\Main\UI\Extension;

\CJSCore::Init(["jquery", "date", "popup", 'ui.fontawesome4', "sidepanel"]);

Extension::load([
    'ui',
    'ui.common',
    'ui.forms',
    'ui.hint',
    'ui.buttons',
    'ui.buttons.icons',
    'ui.entity-selector',
    'ui.notification',
    'ui.select',
]);

include_once 'functions.php';
$Asset = \Bitrix\Main\Page\Asset::getInstance();
$Asset->addJs('/bitrix/js/learning/rights_edit.js');
global $USER;
$ajaxPath = $this->GetFolder() . "/ajax.php";
$pagetitleFlexibleSpace = "lists-pagetitle-flexible-space";
$pagetitleAlignRightContainer = "lists-align-right-container";
$APPLICATION->SetAdditionalCSS("/bitrix/templates/bitrix24/template_styles.css");
$bodyClass = $APPLICATION->GetPageProperty("BodyClass");
$APPLICATION->SetPageProperty("BodyClass", "pagetitle-toolbar-field-view");
$this->SetViewTarget("inside_pagetitle");
$pagetitleFlexibleSpace = "";
$pagetitleAlignRightContainer = "";
$this->EndViewTarget();


?>
<div data-entity="learning-course-view-container" class="learning-course-view-container"
     id="learning-course-view-container">
    <form action="<?= POST_FORM_ACTION_URI ?>" id="COURSE_FORM" method="post"
    >
        <? if ($arResult["COURSE"]["ID"]) { ?>
            <input type="hidden" name="ID" value="<?= $arResult["COURSE"]["ID"] ?>"/>
        <? } ?>
        <div class="view-grid">
            <div class="view-column-left">
                <?php
                render_input('NAME', Loc::getMessage('FIELD_NAME_LABEL'), '', $arResult['COURSE']['NAME']);
                render_text('PREVIEW_TEXT', Loc::getMessage('FIELD_DESCRIPTION_LABEL'), Loc::getMessage('FIELD_DESCRIPTION_DESC'), $arResult['COURSE']['PREVIEW_TEXT'], $arResult["COURSE"]["SHOW_NOTICE"]["PREVIEW_TEXT"]);
                render_files([
                    'placeholder' => Loc::getMessage('FIELD_PICTURE_LABEL'),
                    'name' => 'PREVIEW_PICTURE',
                    'isMultiple' => false,
                    'value' => $arResult['COURSE']['PREVIEW_PICTURE'],
                ]);
                render_entity([
                    'placeholder' => Loc::getMessage('FIELD_SECTION_LABEL'),
                    'hintText' => Loc::getMessage('FIELD_SECTION_DESC'),
                    'jsGlobalName' => 'UF_CATEGORY',
                    'selectorOptions' => [
                        'multiple' => 'Y',
                        'dialogOptions' => [
                            'showAddButton' => true,
                            'showTextBox' => false,
                            'recentTabOptions' => [
                                'visible' => false,
                            ],
                            'context' => 'ithive-entity',
                            'entities' => [
                                [
                                    'id' => 'ithive-user-property-enumeration',
                                    'dynamicLoad' => true,
                                    'searchable' => true,
                                    'dynamicSearch' => true,
                                    'options' => [
                                        'FIELD_NAME' => 'UF_CATEGORY',
                                        'ENTITY_ID' => 'LEARNING_LESSONS',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'fieldId' => 'UF_CATEGORY[]',
                    'allItems' => $arResult['DATA']["UF_CATEGORY"],
                    'selectedItems' => $arResult["USER_FIELDS"]["UF_CATEGORY"]["VALUE"],
                ]);
                render_input('SORT', Loc::getMessage('FIELD_SORT_LABEL'), Loc::getMessage('FIELD_SORT_DESC'), 500);
                render_input('UF_ITHIVE_IPR_COURSE_TIME', Loc::getMessage('FIELD_TIME_LABEL'), '', $arResult["USER_FIELDS"]["UF_ITHIVE_IPR_COURSE_TIME"]["VALUE"], false, "number");
                render_date('UF_IPR_DATE_CREATE', Loc::getMessage('FIELD_DATE_CREATE_LABEL'), Loc::getMessage('FIELD_DATE_CREATE_DESC'));
                render_input('UF_ITHIVE_IPR_COURSE_TAGS', Loc::getMessage('FIELD_TAGS_LABEL'), Loc::getMessage('FIELD_TAGS_DESC'), $arResult["USER_FIELDS"]["UF_ITHIVE_IPR_COURSE_TAGS"]["VALUE"]);
                ?>
                <? if (!empty($arResult["DATA"]["UF_IPR_DIVISION_EXT"]['SHOW_FIELDS']) || !empty($arResult["DATA"]["UF_ITHIVE_POSITIONS_GROUPS_EXT"]['SHOW_FIELDS'])) { ?>
                    <div class="field-ACTIONS">
                        <div class="block_input">
                            <?php
                            $show = false;
                            if (is_array($arResult['DATA']['ACTION_EVENTS_REQUIRED']) && is_array($arResult['DATA']['ACTION_EVENTS_OPTIONAL'])) {
                                if (count($arResult['DATA']['ACTION_EVENTS_REQUIRED']) > 0 || count($arResult['DATA']['ACTION_EVENTS_OPTIONAL']) > 0) $show = true;
                            }
                            ?>
                            <div class="block_input_header">
                                <a class="ipr_link__action"
                                   onclick="BX.Ithive.Course.Add.toggleElement('block-action-events'); BX.Ithive.Course.Add.toggleContent(this, '<?= Loc::getMessage("FIELD_ACTIONS_EVENTS_SHOW") ?>','<?= Loc::getMessage("FIELD_ACTIONS_EVENTS_HIDE") ?>');">
                                    <?= ($show ? Loc::getMessage("FIELD_ACTIONS_EVENTS_HIDE") : Loc::getMessage("FIELD_ACTIONS_EVENTS_SHOW")) ?>
                                </a>
                                <span style="display: block;" class="ipr_link__action_clean" onclick="
                                BX.Ithive.Course.Add.clearSelector('block-action-events');">
                            <?= Loc::getMessage("FIELD_ACTIONS_LABEL_CLEAR") ?>
                            </span>
                            </div>
                            <div id="block-action-events" style="<?= ($show ? "" : 'display: none;') ?>">
                                <?php
                                if (!empty($arResult["DATA"]["UF_IPR_DIVISION_EXT"]['SHOW_FIELDS'])) {

                                    render_entity([
                                        'placeholder' => Loc::getMessage('FIELD_DIVISION_LABEL'),
                                        'jsGlobalName' => 'UF_IPR_DIVISION_EXT',
                                        'selectorOptions' => [
                                            'multiple' => 'Y',
                                            'dialogOptions' => [
                                                'showAddButton' => true,
                                                'showTextBox' => false,
                                                'recentTabOptions' => [
                                                    'visible' => false,
                                                ],
                                                'context' => 'ithive-entity',
                                                'entities' => [
                                                    [
                                                        'id' => 'ithive_iblock_tree',
                                                        'dynamicLoad' => true,
                                                        'searchable' => true,
                                                        'dynamicSearch' => true,
                                                        'options' => [
                                                            'mode' => 'elements',
                                                            'iblockId' => $arResult["USER_FIELDS"]["UF_IPR_DIVISION_EXT"]["SETTINGS"]["IBLOCK_ID"],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        'fieldId' => 'UF_IPR_DIVISION_EXT[]',
                                        'allItems' => $arResult['DATA']["UF_IPR_DIVISION_EXT"]['SHOW_FIELDS'],
                                        'selectedItems' => $arResult["USER_FIELDS"]["UF_IPR_DIVISION_EXT"]["VALUE"],
                                    ]);
                                }
                                $showItems = [];
                                $hideItems = [];
                                foreach ($arResult["DATA"]["UF_ITHIVE_POSITIONS_GROUPS_EXT"]['HIDE_FIELDS'] as $key => $position) {
                                    $hideItems[] = [
                                        'id' =>  $key,
                                        'entityId' => 'ithive_iblock_tree',
                                        'title' => $position,
                                        'hidden' => true,
                                    ];
                                }
                                if (!empty($arResult["DATA"]["UF_ITHIVE_POSITIONS_GROUPS_EXT"]['SHOW_FIELDS'])) {
                                    render_entity([
                                        'placeholder' => Loc::getMessage('FIELD_POSITION_LABEL'),
                                        'jsGlobalName' => 'UF_ITHIVE_POSITIONS_GROUPS_EXT',
                                        'selectorOptions' => [
                                            'multiple' => 'Y',
                                            'dialogOptions' => [
                                                'showAddButton' => true,
                                                'showTextBox' => false,
                                                'recentTabOptions' => [
                                                    'visible' => false,
                                                ],
                                                'items' => $hideItems,
                                                'context' => 'ithive-entity',
                                                'entities' => [
                                                    [
                                                        'id' => 'ithive_iblock_tree',
                                                        'dynamicLoad' => true,
                                                        'searchable' => true,
                                                        'dynamicSearch' => true,
                                                        'itemOptions' => [],
                                                        'options' => [
                                                            'mode' => 'elements',
                                                            'iblockId' => $arResult["USER_FIELDS"]["UF_ITHIVE_POSITIONS_GROUPS_EXT"]["SETTINGS"]["IBLOCK_ID"],
                                                        ],
                                                    ],
                                                ],

                                            ],
                                        ],
                                        'fieldId' => 'UF_ITHIVE_POSITIONS_GROUPS_EXT[]',
                                        'allItems' => $arResult['DATA']["UF_ITHIVE_POSITIONS_GROUPS_EXT"]['SHOW_FIELDS'],
                                        'selectedItems' => $arResult["USER_FIELDS"]["UF_ITHIVE_POSITIONS_GROUPS_EXT"]["VALUE"],
                                    ]);
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                <? } ?>
            </div>
            <div class="view-column-right">
                <?php
                render_bb_redactor(['placeholder' => Loc::getMessage('FIELD_DETAIL_TEXT_LABEL'), 'hintText' => Loc::getMessage("FIELD_DETAIL_TEXT_DESC"), 'name' => 'DETAIL_TEXT', 'DETAIL_TEXT' => $arResult['COURSE']['DETAIL_TEXT'], 'showNotice' => $arResult["COURSE"]["SHOW_NOTICE"]["DETAIL_TEXT"]]);
                ?>
                <div class="field">
                    <div class="label-title"><label><?= Loc::getMessage('FIELD_ACCESS_LABEL'); ?></label></div>
                    <div class="block_input">
                        <?php
                        $readOnly = true;
                        if($arResult['CAN_EDIT'] === true){
                            $readOnly = false;
                        }
                        CLearnRenderRightsEdit::RenderLessonRightsTab($USER->GetID(), 'LESSON_RIGHTS', (($arResult["COURSE"]["LESSON_ID"]) ? $arResult["COURSE"]["LESSON_ID"] : 0), $readOnly);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="ipr-footer ipr-footer-fixed">
        <div class="tasks-form-footer-container">
            <button id="saveCourceButton" class="ui-btn ui-btn-primary"><?= Loc::getMessage("BUTTON_SAVE_LABEL") ?>
            </button>
            <button class="ui-btn ui-btn-light-border"
                    id="cancelCourceButton"><?= Loc::getMessage("BUTTON_CANCEL_LABEL") ?></button>
        </div>
    </div>
</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(function () {
        BX.Ithive.Course.Add.init({
            data: <?=Json::encode($arResult['DATA'])?>,
            SEF_URL_DETAIL_COURSE: '<?=$arParams["SEF_FOLDER"].$arParams["SEF_URL_TEMPLATES"]["course"]?>',
            formID: "COURSE_FORM",
            saveButton: "saveCourceButton",
            cancelButton: "cancelCourceButton",
            container: "learning-course-view-container",
        });

        //prepare searchSelects
        BX.UI.Hint.init(BX('learning-course-view-container'));
    });
</script>

