<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Web\Json;
use Bitrix\Main\UI\Extension;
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
$APPLICATION->SetTitle(Loc::getMessage('PROGRAM_TITLE_' . strtoupper($arResult["ACTION"])));
Loader::includeModule('ithive.ipr');
Extension::load(["ui", "ui.buttons", "ui.common", "ui.hint", "ui.forms", "ui.entity-selector"]);
CJSCore::Init(["jquery"]);
?>
<div data-entity="ipr-view-container" class="ipr-view-container" id="ipr-view-container">

    <form action="" method="post" id="form-program" name="ipr-form-add-program">

        <input hidden name="action" value="<?= $arResult['ACTION'] ?>">
        <?php if (!empty($arResult["PROGRAM_ID"])) { ?>
            <input hidden name="program_id" value="<?= $arResult['PROGRAM_ID'] ?>">
        <? } ?>

        <div class="ipr_block">

            <div class="ipr_block__left">

                <div class="program-name">
                    <div class="label-title">
                        <label><?= Loc::getMessage("PROGRAM_NAME") ?></label>
                    </div>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input name="program_name" type="text" class="ui-ctl-element"
                               value="<?= $arResult['PROGRAM_NAME']; ?>"
                               placeholder="<?= Loc::getMessage('SET_TEMPLATE_NAME') ?>">
                    </div>
                </div>

                <div class="select-template">
                    <div class="label-title">
                        <label><?= Loc::getMessage("PROGRAM_TYPE") ?></label>
                    </div>
                    <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w100">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <select name="program_type" class="ui-ctl-element"
                                onchange="BX.Ithive.IPR.Program.Edit.changeDeadLinePeriod()">
                            <option <?= $arResult['PROGRAM_TYPE'] === 'PROGRAM_IPR' ? 'selected' : '' ?>
                                    value="PROGRAM_IPR"><?= Loc::getMessage("PROGRAM_TYPE1") ?></option>
                            <option <?= $arResult['PROGRAM_TYPE'] === 'PROGRAM_PIS' ? 'selected' : '' ?>
                                    value="PROGRAM_PIS"><?= Loc::getMessage("PROGRAM_TYPE2") ?></option>
                        </select>
                    </div>
                </div>

                <div class="block_input">
                    <div class="block_input__left">
                        <label for="deadline">
                            <div class="label-title">
                                <?= Loc::getMessage('DEADLINE_PERIOD') ?>
                            </div>
                        </label>
                        <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown deadline_period">
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <select class="ui-ctl-element" name="deadline_period">
                                <?php
                                if ($arResult['PROGRAM_TYPE']) {
                                    $periodType = $arResult['PROGRAM_TYPE'] === 'PROGRAM_IPR' ? 'PERIOD' : 'PERIOD_PIS';
                                } else {
                                    $periodType = 'PERIOD';
                                }
                                ?>
                                <?php foreach ($arResult['DEADLINE_PERIOD_LIST'][$periodType] as $option): ?>
                                    <option
                                            value="<?= $option['ID'] ?>"
                                        <?= (int)$arResult['DEADLINE'] === (int)$option['ID'] ? 'selected' : '' ?>
                                    >
                                        <?= $option['VALUE'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="block_input__right">
                        <div class="label-title">
                            <?= Loc::getMessage('DEADLINE_DATE') ?>
                            <div class="tooltip_for_label">
                                <span data-hint="<?= Loc::getMessage('DEADLINE_DATE_WILL_PROCESSED') ?>"></span>
                            </div>
                        </div>
                        <div class="ui-ctl ui-ctl-textbox deadline_date__container">
                            <div class="ui-ctl-element deadline_date__input">
                                <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                                     xmlns="http://www.w3.org/2000/svg" class="deadline_date__icon">
                                    <path d="M12.2203 3.0793C12.416 3.0793 12.6036 3.0037 12.7419 2.86914C12.8801 2.73458 12.9577 2.55212 12.9574 2.36197V1.28648C12.9574 0.890882 12.6274 0.57019 12.2203 0.57019C11.8132 0.57019 11.4832 0.890882 11.4832 1.28648V2.36197C11.4829 2.55212 11.5605 2.73458 11.6987 2.86914C11.837 3.0037 12.0246 3.0793 12.2203 3.0793ZM4.7858 3.15259C5.21693 3.15259 5.56642 2.81294 5.56642 2.39397V1.25862C5.56642 0.839648 5.21693 0.5 4.7858 0.5C4.35467 0.5 4.00518 0.839648 4.00518 1.25862V2.39397C4.00518 2.59517 4.08742 2.78812 4.23382 2.93039C4.38021 3.07266 4.57877 3.15259 4.7858 3.15259ZM15.0369 2.08226H13.8134V2.59833C13.8134 3.45338 13.1002 4.14653 12.2203 4.14653C11.3405 4.14653 10.6272 3.45338 10.6272 2.59833V2.08226H6.37891V2.59833C6.37891 3.45338 5.66565 4.14653 4.7858 4.14653C3.90595 4.14653 3.19269 3.45338 3.19269 2.59833V2.08226H1.96918C1.41963 2.08108 0.894689 2.30361 0.521737 2.69586C0.148786 3.08811 -0.0380839 3.61423 0.00647571 4.14653V14.4679C0.00647571 15.0379 0.481982 15.5 1.06855 15.5H15.9376C16.5241 15.5 16.9996 15.0379 16.9996 14.4679V4.14653C17.0205 3.05844 16.1547 2.14791 15.0369 2.08226ZM15 13.5H2V6.5H15V13.5ZM5.67051 10.1412C5.24496 10.4983 4.86743 10.9061 4.54683 11.3549C4.36168 11.6495 4.24564 11.98 4.20697 12.3231H7.7065V11.422H5.72361C5.78206 11.3258 5.85038 11.2355 5.92753 11.1526C6.01108 11.0604 6.21075 10.874 6.52654 10.5932C6.76081 10.3943 6.97916 10.1783 7.17971 9.94711C7.34448 9.75159 7.47934 9.53399 7.58011 9.30101C7.66391 9.09354 7.70679 8.87261 7.7065 8.64973C7.71489 8.26877 7.55388 7.90278 7.26468 7.64546C6.93122 7.36175 6.49636 7.2168 6.05392 7.2419C5.63544 7.22778 5.22416 7.35023 4.88564 7.58972C4.54331 7.88094 4.34127 8.29757 4.32805 8.73952L5.31684 8.83655C5.31187 8.61594 5.38708 8.40068 5.52925 8.22862C5.81246 7.98824 6.23382 7.98473 6.52123 8.22037C6.64885 8.35566 6.71407 8.53574 6.70178 8.71889C6.69373 8.93292 6.61973 9.13968 6.48936 9.31236C6.24085 9.61208 5.96694 9.89103 5.67051 10.1463V10.1412ZM10.6697 12.3231H11.6351V11.3044H12.283V10.456H11.6351V7.24603H10.7971L8.5381 10.4601V11.3085H10.6697V12.3272V12.3231ZM9.47272 10.4518L10.6697 8.72198V10.456H9.47272V10.4518Z"
                                          fill="#8C8C8C"/>
                                </svg>
                                <?= Loc::getMessage('DEADLINE_DATE_WILL_PROCESSED') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="block_input">
                    <input
                            type="checkbox"
                            class="managers-user-checkbox"
                            name="send_boss_agreement"
                            id="send_boss_agreement"
                        <?= $arResult['SEND_BOSS_AGREEMENT'] ? 'checked' : '' ?>
                    />
                    <label
                            class="ui-ctl-label-text"
                            for="send_boss_agreement"
                    >
                        <?= Loc::getMessage('SEND_TO_BOSS_AGREEMENT') ?>
                    </label><span data-hint="<?= htmlspecialcharsbx(Loc::getMessage('SEND_TO_BOSS_AGREEMENT_HINT')) ?>"></span>
                </div>

                <div class="block_input" <?= count($arResult['EX_FIELDS']) > 0 ?  '' : 'style="display: none"' ?> >
                    <a class="ipr_link__action" href="#"
                       onclick="BX.Ithive.IPR.Program.Edit.controlAdditionalBlock(event)">
                        <span><?= Loc::getMessage('SET') ?></span> <?= Loc::getMessage('ADDITIONAL_FIELDS') ?>
                    </a>
                    <span
                        data-reset-id="extended_fields"
                        style="display: none"
                        class="ipr_link__action_clean"
                        onclick="BX.Ithive.IPR.Program.Edit.resetAdditionalData(event, 'extended_fields')"
                    >
                        <?= Loc::getMessage('CLEAN') ?>
                    </span>
                </div>
                <div class="block_additional" style="display: none">
                    <div class="block_additional__description">
                        <?= Loc::getMessage('ADDITIONAL_FIELDS_DESCRIPTION') ?>
                    </div>

                    <?php foreach ($arResult['EX_FIELDS'] as $fieldData): ?>

                        <label for="<?= $fieldData['CODE'] ?>">
                            <div class="label-title block_additional__label">
                                <?= $fieldData['NAME'] ?>
                            </div>
                        </label>

                        <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w100">
                            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                            <select class="ui-ctl-element" name="<?= $fieldData['CODE'] ?>" onchange="BX.Ithive.IPR.Program.Edit.resetControl()">
                                <option value=""><?= Loc::getMessage('NOT_SET') ?></option>
                                <?php foreach ($fieldData['VALUES'] as $value => $title): ?>
                                    <option
                                            value="<?= $value ?>"
                                        <?= (int)$arResult[$fieldData['CODE']] === (int)$value ? 'selected' : '' ?>
                                    >
                                        <?= $title ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="block_input">
                    <a class="ipr_link__action" href="#"
                       onclick="BX.Ithive.IPR.Program.Edit.controlAdditionalBlock(event)">
                        <span><?= Loc::getMessage('SET') ?></span> <?= Loc::getMessage('TARGET_FUNCTION') ?>
                    </a>
                    <span
                        data-reset-id="target_function"
                        style="display: none"
                        class="ipr_link__action_clean"
                        onclick="BX.Ithive.IPR.Program.Edit.resetAdditionalData(event, 'target_function')"
                    >
                        <?= Loc::getMessage('CLEAN') ?>
                    </span>
                </div>
                <div class="block_additional" style="display: none">
                    <div class="block_additional__description">
                        <?= Loc::getMessage('TARGET_FUNCTION_DESCRIPTION') ?>
                    </div>
                    <label for="target_function">
                        <div class="label-title block_additional__label">
                            <?= Loc::getMessage('TARGET_FUNCTION_LABEL') ?>
                        </div>
                    </label>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <input
                                type="text"
                                class="ui-ctl-element"
                                name="target_function"
                                oninput="BX.Ithive.IPR.Program.Edit.resetControl()"
                                value="<?= $arResult['TARGET_FUNCTION'] ?: '' ?>"
                        >
                    </div>
                </div>

                <div class="block_input">
                    <a class="ipr_link__action" href="#"
                       onclick="BX.Ithive.IPR.Program.Edit.controlAdditionalBlock(event)">
                        <span><?= Loc::getMessage('SET') ?></span> <?= Loc::getMessage('TARGET_POSITION') ?>
                    </a>
                    <span
                        data-reset-id="target_position"
                        style="display: none"
                        class="ipr_link__action_clean"
                        onclick="BX.Ithive.IPR.Program.Edit.resetAdditionalData(event, 'target_position')"
                    >
                        <?= Loc::getMessage('CLEAN') ?>
                    </span>
                </div>
                <div class="block_additional" style="display: none">
                    <div class="block_additional__description">
                        <?= Loc::getMessage('TARGET_POSITION_DESCRIPTION') ?>
                    </div>
                    <label for="target_position">
                        <div class="label-title block_additional__label">
                            <?= Loc::getMessage('TARGET_POSITION_LABEL') ?>
                        </div>
                    </label>
                    <div class="ui-ctl ui-ctl-textbox ui-ctl-w100">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <input type="text" class="ui-ctl-element"
                               value="<?= $arResult['TARGET_POSITION'] ? $arResult['POSITION_LIST'][$arResult['TARGET_POSITION']] : '' ?>"
                               oninput="BX.Ithive.IPR.Program.Edit.processSearch(event)"
                               onfocus="BX.Ithive.IPR.Program.Edit.processSearch(event)"
                               name="target_position_search"
                        >
                        <input
                            type="hidden"
                            name="target_position"
                            value="<?= $arResult['TARGET_POSITION'] ?: '' ?>"
                        >
                    </div>
                    <div data-logic="option_content"></div>
                </div>

                <div class="block_input">
                    <a class="ipr_link__action" href="#"
                       onclick="BX.Ithive.IPR.Program.Edit.controlAdditionalBlock(event)">
                        <span><?= Loc::getMessage('SET') ?></span> <?= Loc::getMessage('NEXT_PROGRAM') ?>
                    </a>
                    <span
                        data-reset-id="next_program"
                        style="display: none"
                        class="ipr_link__action_clean"
                        onclick="BX.Ithive.IPR.Program.Edit.resetAdditionalData(event, 'next_program')"
                    >
                        <?= Loc::getMessage('CLEAN') ?>
                    </span>
                </div>
                <div class="block_additional" style="display: none">
                    <div class="block_additional__description">
                        <?= Loc::getMessage('NEXT_PROGRAM_DESCRIPTION') ?>
                    </div>
                    <label for="next_program">
                        <div class="label-title block_additional__label">
                            <?= Loc::getMessage('NEXT_PROGRAM_LABEL') ?>
                        </div>
                    </label>
                    <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w100">
                        <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                        <input type="text" class="ui-ctl-element"
                               value="<?= $arResult['NEXT_PROGRAM'] ? $arResult['PROGRAM_LIST'][$arResult['NEXT_PROGRAM']] : '' ?>"
                               oninput="BX.Ithive.IPR.Program.Edit.processSearch(event)"
                               onfocus="BX.Ithive.IPR.Program.Edit.processSearch(event)"
                               name="next_program_search"
                        >
                        <input
                            type="hidden"
                            name="next_program"
                            value="<?= $arResult['NEXT_PROGRAM'] ?: '' ?>"
                        >
                    </div>
                    <div data-logic="option_content"></div>
                </div>

                <div class="block_input">
                    <a class="ipr_link__action" href="#"
                       onclick="BX.Ithive.IPR.Program.Edit.controlAdditionalBlock(event)">
                        <span><?= Loc::getMessage('SET') ?></span> <?= Loc::getMessage('AUTOSTART') ?>
                    </a>
                    <span
                        data-reset-id="autostart"
                        style="display: none"
                        class="ipr_link__action_clean"
                        onclick="BX.Ithive.IPR.Program.Edit.resetAdditionalData(event, 'autostart')"
                    >
                        <?= Loc::getMessage('CLEAN') ?>
                    </span>
                </div>
                <div class="block_additional" style="display: none">
                    <div class="block_input mt-0">
                        <input type="checkbox" class="managers-user-checkbox" name="set_auto_start" id="set_auto_start" value="Y" <?=$arResult['AUTO_START'] ? 'checked' : ''?>>
                        <label class="ui-ctl-label-text" for="set_auto_start"><?=Loc::getMessage('AUTOSTART_ON_NEW_USERS')?></label>
                    </div>
                    <div class="ipr-departments-selector-container">
                        <div class="ipr-departments-selector-label"><?=Loc::getMessage('DEPARTMENTS')?> <span data-hint="<?= Loc::getMessage('DEPARTMENTS_HINT') ?>"></span></div>
                        <div id="departments_selector_node"></div>
                    </div>
                    <?php
                    $APPLICATION->IncludeComponent(
                        'ithive:ipr.alert',
                        '.default',
                        [
                            'IN_HTML' => 'Y',
                            'DESCRIPTION' => Loc::getMessage('AUTOSTART_NOTIFY'),
                        ]
                    )
                    ?>
                </div>

                <div class="block_input">
                    <?php
                    $APPLICATION->IncludeComponent(
                        'ithive:ipr.alert',
                        '.default',
                        [
                            'DESCRIPTION' => Loc::getMessage('ALERT_DESCRIPTION')
                        ]
                    )
                    ?>
                </div>

            </div>

            <div class="ipr_block__right">

                <div class="ipr_tip" id="ipr_tip">
                    <div class="label-title">
                        <?= Loc::getMessage('DAY_FOR_COMPLETE') ?>
                    </div>
                    <div class="ipr_tip__icon">
                        <span data-hint="<?= Loc::getMessage('DAY_FOR_COMPLETE_DESCRIPTION') ?>"></span>
                    </div>
                </div>

                <div class="label-title">
                    <label><?= Loc::getMessage("PROGRAM_COMPETENCIES") ?></label>
                </div>
                <? if ($arResult["COMPETENCE_LIST"]): ?>
                    <div class="competentions-wrapper">
                        <ul class="competenties-list" id="competenties-list">
                            <?
                            $intCurrentDepth = 1;
                            $boolFirst = true;

                            foreach ($arResult["COMPETENCE_LIST"] as $arSection) {
                            if ($intCurrentDepth < $arSection['DEPTH_LEVEL']) {
                                if (0 < $intCurrentDepth)
                                    echo "\n", str_repeat("\t", $arSection['DEPTH_LEVEL']), '<ul>';
                            } elseif ($intCurrentDepth == $arSection['DEPTH_LEVEL']) {
                                if (!$boolFirst)
                                    echo '</li>';
                            } else {
                                while ($intCurrentDepth > $arSection['DEPTH_LEVEL']) {
                                    echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                                    $intCurrentDepth--;
                                }
                                echo str_repeat("\t", $intCurrentDepth - 1), '</li>';
                            }

                            echo(!$boolFirst ? "\n" : ''), str_repeat("\t", $arSection['DEPTH_LEVEL']);
                            ?>
                            <li>
                                <div class="competenties-section" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>
                                    <input class="managers-user-checkbox"
                                           data-issection="true"
                                           data-sectionid="<?= $arSection["IBLOCK_SECTION_ID"] ?>"
                                           data-id="<?= $arSection['ID'] ?>"
                                           type="checkbox"
                                           id="competenties-section-<?= $arSection["ID"] ?>"
                                           onchange="BX.Ithive.IPR.Program.Edit.checkSelectedCompetencies(this)">
                                    <label class="managers-checkbox-radio"
                                           for="competenties-section-<?= $arSection["ID"] ?>"></label>
                                    <? echo $arSection["NAME"]; ?>
                                </div>

                                <ul>
                                    <? if (is_array($arSection["ITEMS"])): ?>
                                        <? foreach ($arSection["ITEMS"] as $ID => $ITEM) { ?>
                                            <li class="ipr-col" <?= ($arSection["UF_COLOR"] ? "style='border-left:4px solid " . $arSection["UF_COLOR"] . ";'" : '') ?>>

                                                <input type="checkbox"
                                                       class="managers-user-checkbox" <?= (isset($arResult["PROGRAM_COMPETENCIES"]) && !empty($arResult["PROGRAM_COMPETENCIES"]) && in_array($ID, $arResult["PROGRAM_COMPETENCIES"])) ? 'checked' : '' ?>
                                                       data-sectionID="<?= $arSection["ID"] ?>"
                                                       data-id="<?= $ID ?>"
                                                       data-skillid="<?= $arParams["SKILL_ID"] ?>"
                                                       onchange="BX.Ithive.IPR.Program.Edit.checkCompetenceDuplicates(this);"
                                                       name="compitenties[]"
                                                       id="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"
                                                       value="<?= $ID ?>"/>
                                                <label class="managers-checkbox-radio"
                                                       for="competencies-<?= $ID . '_' . $ITEM['NUMBER'] ?>"></label>

                                                <span class="compitention-name">
                                                        <?= $ITEM["NAME"] ?>
                                                    <span data-hint="<?= $ITEM["PREVIEW_TEXT"] ?>"></span>
                                                </span>

                                            </li>
                                            <?
                                        } ?>
                                    <? endif; ?>
                                </ul>
                                <?
                                $intCurrentDepth = $arSection['DEPTH_LEVEL'];
                                $boolFirst = false;
                                }
                                unset($arSection);
                                while ($intCurrentDepth > 1) {
                                    echo '</li>', "\n", str_repeat("\t", $intCurrentDepth), '</ul>', "\n", str_repeat("\t", $intCurrentDepth - 1);
                                    $intCurrentDepth--;
                                }
                                if ($intCurrentDepth > 0) {
                                    echo '</li>', "\n";
                                }
                                ?>
                        </ul>
                    </div>
                <? endif; ?>

            </div>

        </div>

        <div class="ipr-footer-fixed">
            <div class="tasks-form-footer-container">
                <button type="button" id="ipr-submit-create"
                        class="ui-btn ui-btn-success"><?= Loc::getmessage('PROGRAM_CREATE_BTN') ?></button>
                <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                        onclick="BX.SidePanel.Instance.close();"
                        id="ipr-cancel"><?= Loc::getmessage('PROGRAM_CANCEL_BTN') ?></button>
            </div>
        </div>


    </form>

</div>
<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(
        function () {
            BX.Ithive.IPR.Program.Edit.init({
                mode: '<?=$arParams["ACTION"]?>',
                container: 'ipr-view-container',
                formNode: 'form-program',
                assessingBtn: 'ipr-submit-create',
                data: {
                    deadlinePeriodList: <?=Json::encode($arResult['DEADLINE_PERIOD_LIST'])?>,
                    deadlineCompetenceList: <?=Json::encode(unserialize($arResult['COMPETENCE_DEADLINE']))?>,
                    positionList: <?=Json::encode($arResult['POSITION_LIST'])?>,
                    programList: <?=Json::encode($arResult['PROGRAM_LIST'])?>,
                    selectedDepartmentIds: <?=Json::encode($arResult['AUTO_START_DEPT'] ?: [])?>,
                },
                signedParameters: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>',
                componentName: '<?=CUtil::JSEscape($this->getComponent()->getName())?>'
            });
        }
    );
</script>