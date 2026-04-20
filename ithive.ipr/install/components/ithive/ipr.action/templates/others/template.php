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
                <?= Loc::getMessage('OTHERS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-experience-others" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-experience-others-<?=$compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-experience-others"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <div id="comp-<?= $newCompId; ?>-consult">
                <? if (!empty($arCompetenty['ACTIONS']['others']) && is_array($arCompetenty['ACTIONS']['others'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['others'] as $arOther) {

                        //Получение аватара пользователя
                        $rsUser = CUser::GetByID($arOther['USER']['ID']);
                        $arUser = $rsUser->Fetch();
                        $expertAvatar = CFile::ShowImage($arUser["PERSONAL_PHOTO"], 37, 37, "border=0 width=37 height=37", "", false);


                        $statusEvent = '';
                        $countCompletedEvent = 0;
                        $countIncompleteEvent =0;
                        $countEvents = 0;
                        foreach ($arOther['ACTIONS'] as $arOtherAction) {

                            $status = getElementStatus($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                            if ($status == 'completed') $countCompletedEvent++;
                            if ($status == 'not-completed') $countIncompleteEvent++;
                            $countEvents++;
                        }
                        if ($countIncompleteEvent > 0) $statusEvent = 'not-completed';
                        if ($countCompletedEvent == $countEvents)  $statusEvent = 'completed';
                        ?>

                        <div class="ipr-action-element-area" id="comp-<?= $newCompId; ?>-expert-<?= $arOther['USER']['ID']; ?>">
                            <div class="ipr-action-element ipr-action-element-consult <?= $statusEvent; ?>"
                                <?=$arOther["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                                <?=$arOther["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                                <?=$arOther["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                                <?=$arOther["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                                <?=$arOther["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                            >
                                <div class="ipr-action-element-title">
                                    <? if ($statusEvent == 'completed') { ?>
                                        <span class="ipr-icon-mini ipr-icon-min-completed" data-consult_del_comp="<?= $newCompId; ?>" data-consult_del="<?= $arOther['USER']['ID']; ?>"></span>
                                    <? } ?>
                                    <input type="hidden" class="expert-selected comp-<?= $newCompId; ?>-expert-selected" name="comp[<?= $newCompId; ?>][expert][selected][]" value="<?= $arOther['USER']['ID']; ?>">

                                    <? if (empty($statusEvent)) { ?>
                                        <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL") { ?>
                                            <span class="ipr-icon-mini ipr-icon-min-del expert-remove" data-consult_del_comp="<?= $newCompId; ?>" data-consult_del="<?= $arOther['USER']['ID']; ?>"></span>
                                        <? } ?>
                                    <? } ?>
                                    <? if ($statusEvent == 'completed') { ?>
                                        <span class="ipr-icon-mini ipr-icon-min-completed" data-consult_del_comp="<?= $newCompId; ?>" data-consult_del="<?= $arOther['USER']['ID']; ?>"></span>
                                    <? } ?>

                                    <span class="ipr-action-element-title-name"><?= Loc::getMessage('CONSULT'); ?>:</span>
                                    <div class="expert-user">
                                        <div>
                                            <div class="expert-avatar" style="<? if (empty($expertAvatar)) echo "width: 30px; height: 30px;"; ?>">
                                                <?
                                                if (empty($expertAvatar)) {
                                                    echo "<span class='ipr-icon' style='left:0; top:0;'></span>";
                                                } else {
                                                    echo $expertAvatar;
                                                }
                                                ?>
                                            </div>
                                            <div class="ipr-action-element-title-name"><?= $arOther['LINK']; ?></div>
                                        </div>
                                        <div>
                                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-expert-calendar"></span>
                                            <a class="expert-calendar" target="_blank" href="/company/personal/user/<?= $arOther['USER']['ID']; ?>/calendar/"><?= Loc::getMessage('CALENDAR_EXPERT'); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="ipr-action-meeting">
                                    <?
                                    $arOtherCounter = 0;
                                    foreach ($arOther['ACTIONS'] as $arOtherAction) {
                                        if (!empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                                            $arOtherAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                                        }

                                        if (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                                            $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                                        }

                                        $status = getElementStatus($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                                        ?>
                                        <div class="ipr-action-element-check ipr-action-element-check-expert<? if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                            <div class="ipr-action-element-check-date">
                                                <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check<? if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' icon-event'; ?>"></span>
                                                <label class="action-label-date<?=$arParams['STATUS'] == "WORK" && !empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' view' : ''; ?>">
                                                    <? if ($arParams['STATUS'] == "NEW" ||
                                                        $arParams['STATUS'] == "SOGL" ||
                                                        empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) ||
                                                        ($arParams['STATUS'] == "WORK" && $userCanEdit)
                                                    ) {
                                                        if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                            <div><?=Loc::getMessage("CHOOSE_EVENT_DATE")?></div>
                                                            <input class="choose-date short-date" type="text" onclick="BX.calendar({node: this.parentElement, field: this, callback_after: date => {BX.IPR.chooseDate(this)}, bTime: true, bHideTime: false})" name="comp[<?=$newCompId;?>][consult][<?=$arOther['USER']['ID'];?>][<?=$arOtherAction['ID'];?>]" hidden="">
                                                        <? } else { ?>
                                                            <?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>
                                                        <? } ?>
                                                    <? } else { ?>
                                                        <?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>
                                                    <? } ?>
                                                </label>
                                                <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                    <span class="task-table-remove expert-meeting-remove del-meeting-icon" data-meeting_del_comp="<?= $newCompId; ?>" data-meeting_del="<?= $arOtherAction['ID']; ?>"></span>
                                                <? } ?>
                                            </div>
                                            <div class="ipr-action-element-check-completed<?= empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                                                <label class="action-label <?= $status; ?>">
                                                    <input action-date-to="<?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" style="vertical-align: text-top; margin-left: 20px;" type="checkbox"<?= (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> class="action-done" data-id="<?= $arOtherAction['ID']; ?>">
                                                    <span></span>
                                                </label>
                                                <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED"); ?>
                                                    <? if (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) echo "<br><span class='marked-text'>" . $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <? $arOtherCounter++;
                                    } ?>
                                    <div class="ipr-action-element-check ipr-action-element-check-expert<? if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                    </div>
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                        <label class="action-label-date">
                                            <a class="addmeeting" id="comp-<?=$newCompId;?>-expert-<?=$arOther['USER']['ID'];?>-meeting-selector" data-element="<?=$newCompId;?>" data-comp="<?=$compId;?>" data-expert="<?=$arOther['USER']['ID'];?>"><?= Loc::getMessage('ADD_MEETING'); ?></a>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <?foreach ($arOther['ACTIONS'] as $arOtherAction) {?>
                                <div class="ipr-action-element-note">
                                    <? if (!empty($arOtherAction["~PREVIEW_TEXT"])) {?>
                                        <span class="icon-note-line"></span>
                                        <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][consult][COMMENT][<?= $arOtherAction['ID']; ?>]"><?
                                            echo ($arOtherAction["~PREVIEW_TEXT"]) ?: ""
                                            ?></textarea>
                                        <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                        <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                        <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                    <? } else { ?>

                                        <span class="icon-note-line"></span>
                                        <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][consult][COMMENT][<?= $arOtherAction['ID']; ?>]"><?
                                            echo ($arOtherAction["~PREVIEW_TEXT"]) ?: ""
                                            ?></textarea>
                                        <a class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                        <a style="display: none;" class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                        <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>
                                    <? } ?>
                                </div>
                            <?}?>
                        </div>

                    <? } ?>
                <? } ?>
            </div>
            <? if ($canEdit) { ?>
                <div class="action-block-buttons">
                    <button type="button" class="addexpert ui-btn ui-btn-primary" id="comp-<?= $newCompId; ?>-expert-selector" data-element="<?= $newCompId; ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
                </div>
            <? } ?>
        </div>
    </div>
<? endif; ?>
<? if ($view == 'detail'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('OTHERS'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-experience-others" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-experience-others-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-experience-others"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <? foreach ($arCompetenty['ACTIONS']['others'] as $arOther) {

                $status = getElementStatus($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                $statusEvent = '';
                $countCompletedEvent = 0;
                $countIncompleteEvent =0;
                $countEvents = 0;

                //Получение аватара пользователя
                $rsUser = CUser::GetByID($arOther['USER']['ID']);
                $arUser = $rsUser->Fetch();
                $expertAvatar = CFile::ShowImage($arUser["PERSONAL_PHOTO"], 37, 37, "border=0 width=37 height=37", "", false);

                foreach ($arOther['ACTIONS'] as $arOtherAction) {

                    $status = getElementStatus($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                    if ($status == 'completed') $countCompletedEvent++;
                    if ($status == 'not-completed') $countIncompleteEvent++;
                    $countEvents++;

                }
                if ($countIncompleteEvent > 0) $statusEvent = 'not-completed';
                if ($countCompletedEvent == $countEvents)  $statusEvent = 'completed';
                ?>

                <div class="ipr-action-element ipr-action-element-area ipr-action-element-consult <?= $statusEvent?>" id="comp-<?= $newCompId; ?>-expert-<?= $arOther['USER']['ID']; ?>"
                    <?=$arOther["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                    <?=$arOther["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                    <?=$arOther["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                    <?=$arOther["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                    <?=$arOther["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                >
                    <div class="ipr-action-element-title">
                        <? if ($statusEvent == 'completed') { ?>
                            <span class="ipr-icon-mini ipr-icon-min-completed" data-consult_del_comp="<?= $newCompId; ?>" data-consult_del="<?= $arOther['USER']['ID']; ?>"></span>
                        <? } ?>
                        <span class="ipr-action-element-title-name"><?= Loc::getMessage('CONSULT'); ?>:</span>
                        <div class="expert-user">
                            <div>
                                <div class="expert-avatar" style="<? if (empty($expertAvatar)) echo "width: 30px; height: 30px;"; ?>">
                                    <?
                                    if (empty($expertAvatar)) {
                                        echo "<span class='ipr-icon' style='left:0; top:0;'></span>";
                                    } else {
                                        echo $expertAvatar;
                                    }
                                    ?>
                                </div>
                                <div class="ipr-action-element-title-name"><?= $arOther['LINK']; ?></div>
                            </div>
                            <div>
                                <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-expert-calendar"></span>
                                <a class="expert-calendar" target="_blank" href="/company/personal/user/<?= $arOther['USER']['ID']; ?>/calendar/"><?= Loc::getMessage('CALENDAR_EXPERT'); ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="ipr-action-meeting">
                        <?
                        $arOtherCounter = 0;
                        foreach ($arOther['ACTIONS'] as $arOtherAction) {

                            if (!empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                                $arOtherAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                            }

                            if (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                                $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                            }

                            $status = getElementStatus($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'], $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                            ?>
                            <div class="ipr-action-element-check ipr-action-element-check-expert<? if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                <div class="ipr-action-element-check-date">
                                    <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check<? if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' icon-event'; ?>"></span>

                                    <label class="action-label-date<?=(!empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) ? ' view' : ' no-pointer'; ?>">
                                        <? if ($arParams['STATUS'] == "NEW" ||
                                            $arParams['STATUS'] == "SOGL" ||
                                            empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) ||
                                            ($arParams['STATUS'] == "WORK" && $userCanEdit)
                                        ) {
                                            if (empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                <?= Loc::getMessage("NOT_SELECTED_MEETING") ?>
                                            <? } else { ?>
                                                <?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>
                                            <? } ?>
                                        <? } else { ?>
                                            <?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>
                                        <? } ?>
                                    </label>
                                    <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                        <span class="task-table-remove expert-meeting-remove del-meeting-icon" data-meeting_del_comp="<?= $newCompId; ?>" data-meeting_del="<?= $arOtherAction['ID']; ?>"></span>
                                    <? } ?>
                                </div>
                                <div class="ipr-action-element-check-completed<?= empty($arOtherAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
                                    <label class="action-label <?= $status; ?>">
                                        <input action-date-to="<?= $arOtherAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" style="vertical-align: text-top; margin-left: 20px;" type="checkbox"<?= (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> class="action-done" data-id="<?= $arOtherAction['ID']; ?>">
                                        <span></span>
                                    </label>
                                    <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED"); ?>
                                        <? if (!empty($arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) echo "<br><span class='marked-text'>" . $arOtherAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                                    </p>
                                </div>
                            </div>
                            <? $arOtherCounter++;
                        } ?>
                    </div>
                </div>

                <? if (!empty($arOtherAction["PREVIEW_TEXT"])) {?>
                    <div class="ipr-action-element-note">
                        <span class="icon-note-line"></span>
                        <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arOtherAction["PREVIEW_TEXT"])?></div>
                    </div>
                <? } ?>
            <? } ?>
        </div>
    </div>
<? endif; ?>