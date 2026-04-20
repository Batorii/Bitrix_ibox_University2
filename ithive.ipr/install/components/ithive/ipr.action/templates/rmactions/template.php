<?php

use Bitrix\Main\Localization\Loc;
use IPR\Common;

$arCompetenty = $arParams['COMPETENCY'];
$compId = $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID'];
$newCompId = isset($arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']) ? $arCompetenty['ID'] : 'new-'.$arCompetenty['ID'];
$canEdit = $arParams['CAN_EDIT'];
$arTypeInfo = $arParams['ACTION_TYPE_INFO'];
$view = $arParams['VIEW'];
$userCanEdit = $arResult["USER_CAN_EDIT"];
$userCanEditUp = $arResult["USER_CAN_EDIT_UP"];
?>

<? if ($view == 'edit'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('RM_ACTIONS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-workplace-development" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-workplace-development-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-workplace-development"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <div id="comp-<?= $newCompId; ?>-rmactions-block">
                <? if (!empty($arCompetenty['ACTIONS']['rmactions']) && is_array($arCompetenty['ACTIONS']['rmactions'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['rmactions'] as $arAction) {

                        $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                        if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                            $arAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                        }

                    if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                        $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                    }
                    ?>
                    <div class="ipr-action-element-area"
                         id="comp-<?= $newCompId; ?>-rmaction-<?= $arAction['ID']; ?>"
                        <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                        <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                        <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                        <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                        <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                    >
                        <div class="ipr-action-element <?= $actionStatus; ?>">
                            <div class="ipr-action-element-title">

                                    <? if (empty($actionStatus)) { ?>
                                        <? if (
                                            (($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL") && ($userCanEdit || $userCanEditUp)) ||
                                            (
                                                $arAction['PROPERTIES']['NEC']['VALUE_XML_ID'] != "Y" &&
                                                ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))
                                            )
                                        ) { ?>
                                            <span class="ipr-icon-mini ipr-icon-min-del rmaction-remove"  data-rmaction_del_comp="<?= $newCompId; ?>" data-rmaction_del="<?= $arAction['ID']; ?>"></span>
                                        <? } ?>
                                    <? } ?>
                                    <? if ($actionStatus == 'completed') { ?>
                                        <span class="ipr-icon-mini ipr-icon-min-completed"  data-rmaction_del_comp="<?= $newCompId; ?>" data-rmaction_del="<?= $arAction['ID']; ?>"></span>
                                    <? } ?>
                                    <span class="ipr-action-element-title-name"><?= $arAction['PROPERTIES']['TYPE']['VALUE']; ?>: <?= $arAction['INFO']['NAME']; ?></span>

                                    <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                        <input type="hidden" class="comp-<?= $newCompId; ?>-rmactions-selected" value="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>">
                                    <? } ?>
                                    <input type="hidden" name="comp[<?= $newCompId; ?>][rmactions][selected][]" value="<?= $arAction['ID']; ?>"></div>
                                <div class="ipr-action-element-check ipr-action-element-check-rmaction <? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                        <label class="action-label-date<? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && $arParams['STATUS'] == "WORK") echo ' view'; ?>">
                                            <? if ($arParams['STATUS'] == "NEW" ||
                                                $arParams['STATUS'] == "SOGL" ||
                                                empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ||
                                                ($arParams['STATUS'] == "WORK" && $userCanEdit)
                                            ) {
                                                if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                    <div><?= Loc::getMessage("CHOOSE_EVENT_DATE"); ?></div>
                                                <? } else { ?>
                                                    <div><?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?></div>
                                                <? } ?>
                                            <? } else { ?>
                                                <div><?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?></div>
                                            <? } ?>
                                            <input class="choose-date" type="text"
                                                   name="comp[<?= $newCompId; ?>][rmaction][<?= $arAction['ID'] ?>]"
                                                   value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                                   hidden
                                                   <?php
                                                   if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>
                                                        onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: false, bHideTime: false, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                                   <? } ?>
                                            />
                                        </label>
                                    </div>
                                    <div class="ipr-action-element-check-completed <?= empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                                        <label class="action-label">
                                            <input action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" style="margin-left: 20px;" type="checkbox"<?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> class="action-done" data-id="<?= $arAction['ID']; ?>">
                                            <span></span>
                                        </label>
                                        <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?>
                                            <? if (getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ipr-action-element-note">

                                <? if (!empty($arAction["~PREVIEW_TEXT"])) {?>

                                    <span class="icon-note-line"></span>
                                    <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][rmactions][COMMENT][<?= $arAction['ID']; ?>]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                <? } else { ?>

                                    <span class="icon-note-line"></span>
                                    <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][rmactions][COMMENT][<?= $arAction['ID']; ?>]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a style="display: none;" class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>
                                <? } ?>

                            </div>
                        </div>
                    <? } ?>
                <? } ?>
            </div>
            <div class="action-block-buttons">
                <button type="button" class="addrmaction ui-btn ui-btn-primary" id="comp-<?= $newCompId; ?>-rmaction-selector" data-element="<?= $newCompId; ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
                <button type="button" class="propose-rmaction ui-btn ui-btn-light-border" data-type="rmactions" data-element="<?= $newCompId; ?>" data-comp="<?= $newCompId; ?>"><?= Loc::getMessage('ADD_RMACTION'); ?></button>
            </div>
        </div>
    </div>
<? endif; ?>

<? if ($view=='detail'):?>

    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('RM_ACTIONS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-workplace-development" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-workplace-development-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-workplace-development"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <? foreach ($arCompetenty['ACTIONS']['rmactions'] as $arAction) {
                $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                    $arAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                }

                if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                    $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                }
                ?>
                <div class="ipr-action-element <?=getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])?>"
                    <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                    <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                    <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                    <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                    <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                >
                    <div class="ipr-action-element-title">
                        <? if ($actionStatus == 'completed') { ?>
                            <span class="ipr-icon-mini ipr-icon-min-completed"  data-rmaction_del_comp="<?= $newCompId; ?>" data-rmaction_del="<?= $arAction['ID']; ?>"></span>
                        <? } ?>
                        <span class="ipr-action-element-title-name"><?= $arAction['PROPERTIES']['TYPE']['VALUE']; ?>: <?= $arAction['INFO']['NAME']; ?></span>
                    </div>
                    <div class="ipr-action-element-check ipr-action-element-check-rmaction <? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                        <div class="ipr-action-element-check-date">
                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                            <label class="action-label-date <?=isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y" ? "pointer" : ""?> <?=!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' view' : ''; ?>">
                                <div>
                                    <?php
                                    if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                                        echo $arAction['PROPERTIES']['DATE_TO']['VALUE'];
                                    } else {
                                        echo Loc::getMessage("CHOOSE_EVENT_DATE");
                                    }
                                    ?>
                                </div>
                                <input class="choose-date"
                                       type="text"
                                       name="comp[<?= $newCompId; ?>][rmaction][<?=$arAction['ID']?>]"
                                       data-action-id="<?=$arAction['ID']?>"
                                       value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                       hidden
                                    <?php
                                    if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>
                                        onclick="BX.calendar({node: this.parentElement, field: this, callback_after: () => {BX.IPR.Detail.editActionDate(this, 'rmactions')}, bTime: false, bHideTime: false, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                    <? } ?>
                                />
                            </label>
                        </div>
                        <?php if ($canEdit){ ?>
                        <div class="ipr-action-element-check-completed<?= empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                            <label class="action-label">
                                <input action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" style="margin-left: 20px;" type="checkbox"<?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> class="action-done" data-id="<?= $arAction['ID']; ?>">
                                <span></span>
                            </label>
                            <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?>
                                <? if (getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                            </p>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="ipr-action-element-note">
                    <? if (!empty($arAction["~PREVIEW_TEXT"])) {?>
                        <span class="icon-note-line"></span>
                        <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arAction["~PREVIEW_TEXT"])?></div>
                    <? } ?>
                </div>
            <? } ?>
        </div>
    </div>
<? endif; ?>
