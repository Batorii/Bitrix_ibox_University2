<?php

use Bitrix\Main\Localization\Loc;
use IPR\Common;

$arCompetenty = $arParams['COMPETENCY'];
$compId = $arCompetenty['PROPERTIES']['COMPETENCY']['VALUE'] ?: $arCompetenty['ID'];
$newCompId = isset($arCompetenty['PROPERTIES']['COMPETENCY']['VALUE']) ? $arCompetenty['ID'] : 'new-'.$arCompetenty['ID'];
$arTypeInfo = $arParams['ACTION_TYPE_INFO'];
$canEdit = $arParams['CAN_EDIT'];
$view = $arParams['VIEW'];
$userCanEdit = $arResult["USER_CAN_EDIT"];
$userCanEditUp = $arResult["USER_CAN_EDIT_UP"];
?>
<? if ($view == 'edit'):?>
    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('EVENTS'); ?>
            </div>
            <div compId="<?=$compId?>" prompt-type="prompt-event" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-event-<?=$compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-event"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <div id="comp-<?= $newCompId; ?>-events">
                <? if (!empty($arCompetenty['ACTIONS']['events']) && is_array($arCompetenty['ACTIONS']['events'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['events'] as $arAction) {

                        $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                        if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                            $arAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                        }

                        if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                            $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                        }
                    ?>
                    <div class="ipr-action-element-area" id="<?= $arAction['ID']; ?>-container"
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
                                    ) {?>
                                        <span class="ipr-icon-mini ipr-icon-min-del event-remove" data-event_del="<?= $arAction['ID']; ?>"></span>
                                    <? } ?>
                                <? } ?>
                                <? if ($actionStatus == 'completed') { ?>
                                    <span class="ipr-icon-mini ipr-icon-min-completed" data-event_del="<?= $arAction['ID']; ?>"></span>
                                <? } ?>

                                    <span class="ipr-action-element-title-name"><?= $arAction['INFO']['NAME']; ?></span>
                                    <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                        <input type="hidden" class="comp-<?= $newCompId; ?>-events-selected" name="comp[<?= $newCompId; ?>][events][selected][<?= $arAction['ID']; ?>]" value="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>">
                                    <? } ?>
                                </div>
                                <div class="ipr-action-element-check ipr-action-element-check-event<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                    <div class="ipr-action-element-check-date">
                                        <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                        <label
                                            <? if ($arParams['STATUS'] == "NEW"
                                                || $arParams['STATUS'] == "SOGL"
                                                || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])||
                                                ($arParams['STATUS'] == "WORK" && empty($arAction['PROPERTIES']['DATE_TO']['VALUE']))
                                            ) {
                                                $editable = true; ?>
                                                data-event="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>"
                                                data-calevent="<? echo(!empty($arAction['PROPERTIES']['EVENT_ID']['VALUE']) ? $arAction['PROPERTIES']['EVENT_ID']['VALUE'] : 0); ?>"
                                                id="<?= $newCompId; ?>-event-<?= $arAction['ID']; ?>"
                                            <?} else {
                                                $editable = false;
                                            }?>

                                                class="action-label-date required editable  <?= $editable ? "event-find-date" : "view"?>">
                                            <? echo (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? $arAction['PROPERTIES']['DATE_TO']['VALUE'] : Loc::getMessage('CHOOSE_EVENT_DATE') ); ?>
                                            <input type="hidden" id="<?= $newCompId; ?>-event-<?= $arAction['ID']; ?>-calID" name="comp[<?= $newCompId; ?>][event][<?= $arAction['ID']; ?>]" value="<?= $arAction['PROPERTIES']['EVENT_ID']['VALUE']; ?>">
                                        </label>
                                    </div>
                                    <div class="ipr-action-element-check-completed<?= (empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : '' ); ?>">
                                        <label class="action-label">
                                            <input class="action-done" action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" type="checkbox" <?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> data-id="<?= $arAction['ID']; ?>" hidden>
                                            <span></span>
                                        </label>
                                        <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?>
                                            <? if ($actionStatus == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ipr-action-element-note">
                                <? if (!empty($arAction["~PREVIEW_TEXT"])) {?>
                                    <span class="icon-note-line"></span>
                                    <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][events][selected][<?= $arAction['ID']; ?>][COMMENT]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                <? } else { ?>
                                    <span class="icon-note-line"></span>
                                    <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][events][selected][<?= $arAction['ID']; ?>][COMMENT]"><?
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


            <? if ($canEdit) { ?>
                <div class="action-block-buttons">
                    <button type="button" class="choose-event ui-btn ui-btn-primary" id="event_choser-<?= $newCompId ?>" data-element="<?= $newCompId ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
                    <button type="button" class="propose-event ui-btn ui-btn-light-border" data-type="events" data-comp="<?= $newCompId ?>"><?= Loc::getMessage('ADD_EVENT'); ?></button>
                </div>
            <? } ?>
        </div>
    </div>
<?endif; ?>
<? if ($view=='detail'):?>

    <div class="ipr-action">

        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('EVENTS'); ?>
            </div>
            <div compId="<?=$compId?>" prompt-type="prompt-event" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-event-<?=$compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-event"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>


        <div class="ipr-action-content">
            <? foreach ($arCompetenty['ACTIONS']['events'] as $arAction) {

                $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':') > 1) {
                    $arAction['PROPERTIES']['DATE_TO']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_TO']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_TO']['VALUE'], ':'));
                }

                if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) && substr_count($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':') > 1) {
                    $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = mb_substr($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], 0, mb_strrpos($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'], ':'));
                }
                ?>
                <div class="ipr-action-element <?= $actionStatus?>"
                    <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                    <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                    <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                    <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                    <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                >
                    <div class="ipr-action-element-title">
                        <? if ($actionStatus == 'completed') { ?>
                            <span class="ipr-icon-mini ipr-icon-min-completed" data-event_del="<?= $arAction['ID']; ?>"></span>
                        <? } ?>
                        <span class="ipr-action-element-title-name"><?= $arAction['INFO']['NAME']; ?></span>
                    </div>
                    <div class="ipr-action-element-check ipr-action-element-check-event<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                        <div class="ipr-action-element-check-date">
                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check <?=empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? 'icon-event' : ''?>"></span>
                            <? if (!empty($arAction['PROPERTIES']['EVENT_ID']['VALUE'])) { ?>
                                <a class="ipr-action-element-link action-label-date" target="_blank" href="/calendar/?EVENT_ID=<?= $arAction['PROPERTIES']['EVENT_ID']['VALUE']?>"><?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?></a>
                            <? } else {
                                ?>
                                <label class="action-label-date event-find-date <?=isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y" && $arAction['PROPERTIES']['EVENT_ID']['VALUE'] ? "pointer" : ""?> <?=!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' view' : ''; ?>"
                                       id="<?= $newCompId; ?>-event-<?= $arAction['ID']; ?>"
                                       data-event="<?=$arAction['PROPERTIES']['ACT_ID']['VALUE'];?>"
                                >
                                    <? echo (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? $arAction['PROPERTIES']['DATE_TO']['VALUE'] : Loc::getMessage('CHOOSE_EVENT_DATE') ); ?>
                                    <input id="<?= $newCompId; ?>-event-<?= $arAction['ID']; ?>-calID"
                                           data-action-id="<?=$arAction['ID']?>"
                                           class="choose-date"
                                           data-event="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>"
                                           data-calevent="0"
                                           hidden
                                           value="<?= $arAction['PROPERTIES']['EVENT_ID']['VALUE']; ?>"

                                    />
                                </label>
                            <? } ?>
                        </div>
                        <div class="ipr-action-element-check-completed<?= (empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : '' ); ?>">
                            <label class="action-label">
                                <input action-date-to="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" type="checkbox"<?= (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) ? ' checked' : '' ); ?> class="action-done" data-id="<?= $arAction['ID']; ?>" hidden>
                                <span></span>
                            </label>
                            <p class="action-status-detailed"><?= Loc::getMessage("COMPLETED")?>
                                <? if (getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']) == 'completed') echo "<br><span class='marked-text'>" . $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] . "</span>"; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="ipr-action-element-note">
                    <? if (!empty($arAction["PREVIEW_TEXT"])) {?>
                        <span class="icon-note-line"></span>
                        <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arAction["PREVIEW_TEXT"])?></div>
                    <? } ?>
                </div>
            <? } ?>
        </div>
    </div>
<?endif; ?>
