<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;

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
$APPLICATION->SetTitle($arResult['TITLE']);

Loader::includeModule('ithive.ipr');

Extension::load([
    'ui',
    'ui.common',
    'ui.buttons',
    'ui.hint',
    'ui.forms',
    'ui.entity-selector',
    'jquery',
    'date',
]);
?>

<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">
    <form action="" method="post" id="ipr-add" name="ipr-add">
        <div class="ipr_block">

            <div class="ipr_block__left">
                <?php if ($arResult['TYPE'] !== 'position' && $arResult['TYPE'] !== 'free'): ?>
                    <div class="block_additional" style="padding-top: 0px;">
                        <label style="display: flex" for="development_template">
                            <div class="label-title block_additional__label">
                                <?= Loc::getMessage('IPR_ADD_SELECT_TEMPLATE') ?>
                            </div>
                        </label>
                        <div id="template_current">
                            <input type="hidden" name="template_current" value="">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="select-manager">
                    <div class="label-title">
                        <label for="manager"><?= Loc::getMessage("IPR_ADD_SELECT_MANAGER") ?></label>
                    </div>
                    <div id="select-manager-input">
                        <?php
                        $manager = [];
                        if (isset($arResult["USER"]["MANAGER"]) && !empty($arResult["USER"]["MANAGER"])) {
                            $manager[] = "U" . $arResult["USER"]["MANAGER"];
                        }
                        $APPLICATION->IncludeComponent(
                            "bitrix:main.user.selector",
                            "",
                            [
                                "ID" => "select-manager-input",
                                "API_VERSION" => 3,
                                "LIST" => $manager,
                                "INPUT_NAME" => "manager",
                                "USE_SYMBOLIC_ID" => true,
                                "BUTTON_SELECT_CAPTION" => Loc::getMessage("IPR_ADD_SELECT"),
                                "BUTTON_SELECT_CAPTION_MORE" => Loc::getMessage("IPR_ADD_CHANGE_MANAGER"),
                                "SELECTOR_OPTIONS" =>
                                    [
                                        "enableUsers" => "Y",
                                        "userSearchArea" => "I",
                                        "allowUserSearch" => "Y"
                                    ]
                            ]
                        );
                        ?>
                        <div class="block_input">
                            <input class="managers-user-checkbox" id="send_boss_agreement" type="checkbox" name="send_boss_agreement" <?= $arResult['SEND_BOSS_AGREEMENT'] ? "checked" : "" ?>/>
                            <label class="ui-ctl-label-text send-boss-agreement" for="send_boss_agreement">
                                <?= Loc::getMessage('SEND_TO_BOSS_AGREEMENT') ?>
                            </label>
                            <span data-hint="<?= htmlspecialchars(Loc::getMessage('SEND_TO_BOSS_AGREEMENT_HINT'), ENT_QUOTES, LANG_CHARSET) ?>"></span>
                        </div>
                    </div>
                </div>
                <div class="select-term" id="select-term">
                    <div class="select-period">
                        <div class="label-title">
                            <label for="term"><?= Loc::getMessage("IPR_ADD_SELECT_TERM") ?></label>
                        </div>
                        <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <select class="ui-ctl-element" name="term"
                                    onchange="BX.Ithive.IPR.Program.IprAdd.setDateClose(this);">
                                <?php foreach ($arResult["TERMS"] as $xml => $term): ?>
                                    <option value="<?= $xml ?>" data-id="<?= $term["ID"] ?>" data-date="<?= $term["DATE"] ?>" <?= $term["SELECTED"] ? "selected" : "" ?>>
                                        <?= $term["VALUE"] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="view-date-close">
                        <div class="label-title">
                            <label><?= Loc::getMessage("IPR_ADD_TERM_DATE_CLOSE") ?></label>
                        </div>
                        <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
                            <input class="ui-ctl-element" id="pis-date-close" type="text" name="date_close"
                                value="<?= $arResult["DATE_CLOSE"] ?>" readonly 
                                placeholder="<?= $arResult["DATE_CLOSE"] ?>">
                            <div id="warning-program-deadline-date" class="display_none">
                                <?= Loc::getMessage("WARNING_DEADLINE_DATE") ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?
                    $arBase = [
                        "TARGET_FUNCTION_CLASS" => empty($arResult["TARGET_FUNCTION"]) ? "display_none" : "",
                        "TARGET_POSITION_TEXT" => !$arResult["TARGET_POSITION"]["DISABLED"] ? Loc::getMessage("SET") : Loc::getMessage("HIDE"),
                        "TARGET_POSITION_CLASS_1" => empty($arResult["TARGET_POSITION"]["ID"]) ? "display_none" : "",
                        "TARGET_POSITION_CLASS_2" => !$arResult["TARGET_POSITION"]["DISABLED"] ? "display_none" : "",
                        "NEXT_PROGRAM_CLASS" => empty($arResult["NEXT_PROGRAM"]["ID"]) ? "display_none" : "",
                    ];
                ?>
                <?if ($arResult["TARGET_FUNCTION_VISIBLE"]) {?>
                    <div class="block_input">
                        <a class="ipr_link__action" href="#" onclick="BX.Ithive.IPR.Program.IprAdd.controlAdditionalBlock(event)">
                            <span><?= Loc::getMessage("SET") ?> </span>
                            <?= Loc::getMessage('TARGET_FUNCTION') ?>
                        </a>
                        <span class="ipr_link__action_clean <?= $arBase["TARGET_FUNCTION_CLASS"] ?>" data-reset-id="target_function" onclick="BX.Ithive.IPR.Program.IprAdd.resetAdditionalData(event, 'target_function')">
                            <?= Loc::getMessage('CLEAN') ?>
                        </span>
                    </div>

                    <div class="block_additional display_none">
                        <div class="block_additional__description">
                            <?= Loc::getMessage('TARGET_FUNCTION_DESCRIPTION') ?>
                        </div>
                        <label for="target_function">
                            <div class="label-title block_additional__label">
                                <?= Loc::getMessage('TARGET_FUNCTION_LABEL') ?>
                            </div>
                        </label>
                        <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                            <input class="ui-ctl-element" type="text" name="target_function" oninput="BX['Ithive'].IPR.Program.IprAdd.controlResetButton()" value="<?= $arResult["TARGET_FUNCTION"] ?>">
                        </div>
                    </div>
                <?}?>
                <?if ($arResult["TARGET_POSITION_VISIBLE"]) {?>
                    <div class="block_input">
                        <a class="ipr_link__action" href="#" onclick="BX.Ithive.IPR.Program.IprAdd.controlAdditionalBlock(event)">
                            <span><?= $arBase["TARGET_POSITION_TEXT"] ?> </span>
                            <?= Loc::getMessage('TARGET_POSITION') ?>
                        </a>
                        <?php if (!$arResult["TARGET_POSITION"]["DISABLED"]): ?>
                            <span class="ipr_link__action_clean <?= $arBase["TARGET_POSITION_CLASS_1"] ?>" data-reset-id="target_position" onclick="BX.Ithive.IPR.Program.IprAdd.resetAdditionalData(event, 'target_position')">
                                <?= Loc::getMessage('CLEAN') ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="block_additional <?= $arBase["TARGET_POSITION_CLASS_2"] ?>">
                        <div class="block_additional__description">
                            <?= Loc::getMessage('TARGET_POSITION_DESCRIPTION') ?>
                        </div>
                        <label for="target_position">
                            <div class="label-title block_additional__label">
                                <?= Loc::getMessage('TARGET_POSITION_LABEL') ?>
                            </div>
                        </label>
                        <div id="target_position">
                            <input type="hidden" name="target_position" value="<?= $arResult["TARGET_POSITION"]["ID"] ?>">
                        </div>
                    </div>
                <?}?>
                <?if ($arResult["NEXT_PROGRAM_VISIBLE"]) {?>
                    <div class="block_input">
                        <a class="ipr_link__action" href="#" onclick="BX.Ithive.IPR.Program.IprAdd.controlAdditionalBlock(event)">
                            <span><?= Loc::getMessage("SET") ?> </span>
                            <?= Loc::getMessage('NEXT_PROGRAM') ?>
                        </a>
                        <span class="ipr_link__action_clean <?= $arBase["NEXT_PROGRAM_CLASS"] ?>" data-reset-id="next_program" onclick="BX.Ithive.IPR.Program.IprAdd.resetAdditionalData(event, 'template_next')">
                            <?= Loc::getMessage('CLEAN') ?>
                        </span>
                    </div>

                    <div class="block_additional display_none">
                        <div class="block_additional__description">
                            <?= Loc::getMessage('NEXT_PROGRAM_DESCRIPTION') ?>
                        </div>
                        <label for="next_program">
                            <div class="label-title block_additional__label">
                                <?= Loc::getMessage('NEXT_PROGRAM_LABEL') ?>
                            </div>
                        </label>
                        <div id="template_next">
                            <input type="hidden" name="template_next" value="<?= $arResult["NEXT_PROGRAM"]["ID"] ?>">
                        </div>
                    </div>
                <?}?>
                <div class="block_input">
                    <?php
                    $APPLICATION->IncludeComponent(
                        "ithive:ipr.alert",
                        ".default",
                        [
                            "DESCRIPTION" => Loc::getMessage("ALERT_DESCRIPTION")
                        ]
                    )
                    ?>
                </div>
            </div>

            <div class="ipr_block__right">
                <div class="competencies-description"><?= Loc::getMessage("IPR_COMP_BLOCKED_AND_ACTIVE_WARNING") ?></div>
                <?php if ($arResult['ASSESSMENT_360_ENABLED']): ?>
                    <div class="competence-description-item">
                        <div class="icon-user-score">X.X</div>
                        <div class="competence-description-item-text"><?= Loc::getMessage("IPR_COMP_DESCRIPTION_CURRENT_USER_MARK") ?></div>
                    </div>
                <?php endif; ?>
                
                <?
                $arDesc = [
                    ["icon-user-not-comp", Loc::getMessage("IPR_COMP_DESCRIPTION_USER_HAS_NOT_COMP")],
                    ["icon-user-has-comp", Loc::getMessage("IPR_COMP_DESCRIPTION_USER_HAS_COMP")],
                    ["icon-user-is-expert", Loc::getMessage("IPR_COMP_DESCRIPTION_USER_IS_EXPERT")],
                ];
                foreach ($arDesc as $desc) {?>
                    <div class="competence-description-item">
                        <div class="<?= $desc[0] ?>"></div>
                        <div class="competence-description-item-text"><?= $desc[1] ?></div>
                    </div>
                <?}?>

                <input type="hidden" name="user_id" value="<?= $arResult['USER']["ID"] ?>"/>
                <input type="hidden" name="current_position" value="<?= $arResult['USER_POSITION']['ID'] ?>"/>

                <?php
                $APPLICATION->IncludeComponent(
                    "ithive:competence.list",
                    "ipr",
                    [
                        "USER_ID" => $arResult["USER"]["ID"],
                        "MODULE_LIST_OPTION" => $arResult["MODULE_LIST_OPTION"],
                        "COMPETENCIES_IPR" => $arResult["COMPETENCIES"],
                        "TYPE_IPR" => $arResult["TYPE"]
                    ]
                )
                ?>

            </div>

        </div>

        <div class="ipr-footer-fixed">
            <div class="tasks-form-footer-container">
                <button class="ui-btn ui-btn-primary" id="ipr-submit-create" type="button"><?= Loc::getmessage('IPR_CREATE_BTN') ?></button>
                <button class="ui-btn ui-btn-link" id="ipr-cancel" type="button" onclick="BX.SidePanel.Instance.getTopSlider().close();"><?= Loc::getmessage('IPR_ADD_CANCEL_BTN') ?></button>
            </div>
        </div>

    </form>

</div>

<script>
    BX.message(<?=CUtil::PhpToJSObject(Loc::loadLanguageFile(__FILE__))?>);
    BX.ready(
        function () {
            BX['Ithive'].IPR.Program.IprAdd.init({
                userId: <?= $arResult["USER"]["ID"] ?>,
                mode: '<?=$arResult['TYPE']?>',
                container: BX('ipr-view-container'),
                tagSelectorDataList: <?=CUtil::PhpToJSObject($arResult['TAG_SELECTOR_DATA_LIST'])?>,
                programList: <?= CUtil::PhpToJSObject($arResult["PROGRAM_ALL_TEMPLATES"]) ?>,
                positionList: <?= CUtil::PhpToJSObject($arResult["POSITION_LIST"]) ?>,
                title: '<?= $arResult["TITLE"] ?>',
                submitBtnNode: 'ipr-submit-create'
            });
        }
    );
</script>