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
                <?= Loc::getMessage('SELF_ED'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-self-education" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-self-education-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-self-education"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">

            <div id="comp-<?= $newCompId; ?>-books-block">
                <? if (!empty($arCompetenty['ACTIONS']['library']) && is_array($arCompetenty['ACTIONS']['library'])) { ?>
                    <? foreach ($arCompetenty['ACTIONS']['library'] as $arAction) {

                        $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);
                        $bookName = isset($arAction['PROPERTIES']['ACT_ID']['BOOK_NAME']) ? $arAction['PROPERTIES']['ACT_ID']['BOOK_NAME'] : '';

                        if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                          $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                        }

                        if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                          $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
                        }
                    ?>
                    <div class="ipr-action-element-area"
                         id="comp-<?= $newCompId; ?>-book-<?= $arAction['ID']; ?>"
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
                                        <span class="ipr-icon-mini ipr-icon-min-del book-remove"  data-book_del_comp="<?= $newCompId; ?>" data-book_del="<?= $arAction['ID']; ?>"></span>
                                    <? } ?>
                                <? } ?>
                                <? if ($actionStatus == 'completed') { ?>
                                    <span class="ipr-icon-mini ipr-icon-min-completed"  data-book_del_comp="<?= $newCompId; ?>" data-book_del="<?= $arAction['ID']; ?>"></span>
                                <? } ?>

                                    <span class="ipr-action-element-title-name"><?= Loc::getMessage("IPR_BOOK")?></span>
                                    <a target="_blank" href="/library/<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']?>/"><?= $bookName?></a>

                                <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                    <input type="hidden" class="comp-<?= $newCompId; ?>-books-selected" value="<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']; ?>">
                                <? } ?>
                                <input type="hidden" name="comp[<?= $newCompId; ?>][books][selected][]" value="<?= $arAction['ID']; ?>">
                            </div>
                            <div class="ipr-action-element-check ipr-action-element-check-library<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                                <div class="ipr-action-element-check-date">
                                    <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                                    <? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                        <?= Loc::getMessage('READ_TO'); ?>:&nbsp;<br>
                                    <? } ?>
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
                                            <? if ($arParams['STATUS'] == "NEW" || $arParams['STATUS'] == "SOGL" || empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                <? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                                    onclick="BX.calendar({node: this.parentElement, field: this, bTime: false, bHideTime: false, callback_after: date => {BX.IPR.chooseDate(this)}});"
                                                <? } else { ?>
                                                    onclick="BX.calendar({node: this.parentElement, field: this, bTime: false, bHideTime: false, callback_after: date => {BX.IPR.chooseDate(this)}, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                                <? } ?>
                                            <? } ?>
                                            <? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) && $arParams['STATUS'] != "WORK") { ?>
                                                onclick="BX.calendar({node: this.parentElement, field: this, bTime: false, callback_after:  date => {BX.IPR.chooseDate(this)}, bHideTime: false, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                            <? } ?>
                                            name="comp[<?= $newCompId; ?>][book][<?=$arAction['ID'];?>]" value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>" hidden>
                                    </label>
                                </div>
                                <div class="ipr-action-element-check-completed<?= empty($arAction['PROPERTIES']['DATE_TO']['VALUE']) ? ' keep' : ''; ?>">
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
                                    <textarea readonly placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note textarea-note-show-text form-control" rows="2" name="comp[<?= $newCompId; ?>][books][COMMENT][<?= $arAction['ID']; ?>]"><?
                                        echo ($arAction["~PREVIEW_TEXT"]) ?: ""
                                        ?></textarea>
                                    <a style="display: none;" class="add-note"><?= Loc::getMessage('ADD_NOTE'); ?></a>
                                    <a class="edit-note"><?= Loc::getMessage('EDIT_NOTE'); ?></a>
                                    <button style="display: none; margin-top: 10px" type="button" class="save-note ui-btn ui-btn-primary"><?= Loc::getMessage('SAVE_NOTE'); ?></button>

                                <? } else { ?>

                                    <span class="icon-note-line"></span>
                                    <textarea style="display: none;" placeholder="<?= Loc::getMessage("NOTATION")?>" class="textarea-note form-control" rows="2" name="comp[<?= $newCompId; ?>][books][COMMENT][<?= $arAction['ID']; ?>]"><?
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
                    <button type="button" class="addbook ui-btn ui-btn-primary"id="comp-<?= $newCompId; ?>-book-selector" data-element="<?= $newCompId; ?>" data-comp="<?= $compId; ?>"><?= $arTypeInfo['PROPERTY_BUTTON_TEXT_VALUE']; ?></button>
                    <button type="button" class="propose-book ui-btn ui-btn-light-border" data-type="library" data-comp="<?= $newCompId; ?>"><?= Loc::getMessage('ADD_BOOK'); ?></button>
                </div>
            <? } ?>
        </div>
    </div>
<? endif; ?>

<? if ($view=='detail'):?>

    <div class="ipr-action">
        <div class="ipr-action-header">
            <div class="ipr-action-header-title">
                <?= Loc::getMessage('SELF_ED'); ?>
            </div>
            <div compId="<?= $compId?>" prompt-type="prompt-self-education" class="ipr-icon-mini icon-mini-prompt" id="icon-prompt-self-education-<?= $compId?>"></div>
            <div class="show-prompt fadeOut" id="prompt-self-education"><?= $arTypeInfo['PROPERTY_PROMPT_VALUE']; ?></div>
            <div class="ipr-action-header-promo">
                <?= $arTypeInfo['PROPERTY_HEADER_PROMO_VALUE']; ?>
            </div>
        </div>

        <div class="ipr-action-content">
            <? foreach ($arCompetenty['ACTIONS']['library'] as $arAction) {
                $bookName = isset($arAction['PROPERTIES']['ACT_ID']['BOOK_NAME']) ? $arAction['PROPERTIES']['ACT_ID']['BOOK_NAME'] : '';
                $actionStatus = getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE']);

                if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) {
                  $arAction['PROPERTIES']['DATE_TO']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_TO']['VALUE']))->format('d.m.Y');
                }

                if (!empty($arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])) {
                  $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'] = (new DateTime($arAction['PROPERTIES']['DATE_CLOSED']['VALUE']))->format('d.m.Y');
                }

                ?>
                <div class="ipr-action-element <?=getElementStatus($arAction['PROPERTIES']['DATE_TO']['VALUE'], $arAction['PROPERTIES']['DATE_CLOSED']['VALUE'])?>"
                    <?=$arAction["NOT_MARKED"] == "Y" ? "data-not-marked" : ""?>
                    <?=$arAction["OVERDUE"] == "Y" ? "data-overdue" : ""?>
                    <?=$arAction["ON_WEEK"] == "Y" ? "data-on-week" : ""?>
                    <?=$arAction["NEXT_FOUR_WEEKS"] == "Y" ? "data-next-four-weeks" : ""?>
                    <?=$arAction["WITHOUT_DATE_TO"] == "Y" ? "data-without-date-to" : ""?>
                >
                    <div class="ipr-action-element-title">
                        <? if ($actionStatus == 'completed') { ?>
                            <span class="ipr-icon-mini ipr-icon-min-completed"  data-book_del_comp="<?= $newCompId; ?>" data-book_del="<?= $arAction['ID']; ?>"></span>
                        <? } ?>
                        <span class="ipr-action-element-title-name"><?= Loc::getMessage("IPR_BOOK")?></span>
                        <a target="_blank" href="/library/<?= $arAction['PROPERTIES']['ACT_ID']['VALUE']?>/"><?= $bookName?></a>
                    </div>
                    <div class="ipr-action-element-check ipr-action-element-check-library<? if (empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' ipr-action-no-date'; ?>">
                        <div class="ipr-action-element-check-date">
                            <span style="vertical-align: text-top;" class="ipr-icon-mini icon-mini-date-check"></span>
                            <? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) { ?>
                                <?= Loc::getMessage('READ_TO'); ?>:&nbsp;<br>
                            <? } ?>
                            <label class="action-label-date<? if (!empty($arAction['PROPERTIES']['DATE_TO']['VALUE'])) echo ' view'; ?>">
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
                                       name="comp[<?= $arCompetenty['ID']; ?>][book][<?= $arAction['ID']; ?>]"
                                       data-action-id="<?=$arAction['ID']?>"
                                       value="<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>"
                                       hidden
                                    <?php
                                    if (isset($arParams["CAN_EDIT_ACTION_DEADLINE_DATE"]) && $arParams["CAN_EDIT_ACTION_DEADLINE_DATE"] === "Y") { ?>
                                        onclick="BX.calendar({node: this.parentElement, field: this, callback_after: () => {BX.IPR.Detail.editActionDate(this, 'library')}, bTime: false, bHideTime: false, currentTime: '<?= $arAction['PROPERTIES']['DATE_TO']['VALUE']; ?>'});"
                                    <? } ?>
                                />
                            </label>
                            <input type="hidden" id="<?= $arCompetenty['ID']; ?>-event-<?= $arAction['ID']; ?>-calID" name="comp[<?= $arCompetenty['ID']; ?>][event][<?= $arAction['ID']; ?>]" value="<?= $arAction['PROPERTIES']['EVENT_ID']['VALUE']; ?>">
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
                    <? if (!empty($arAction["PREVIEW_TEXT"])) {?>
                        <span class="icon-note-line"></span>
                        <div class="icon-note-text"><?=Common::replaceAllLinksWithHtmlHref($arAction["PREVIEW_TEXT"])?></div>
                    <? } ?>
                </div>
            <? } ?>
        </div>
    </div>
<?endif; ?>
