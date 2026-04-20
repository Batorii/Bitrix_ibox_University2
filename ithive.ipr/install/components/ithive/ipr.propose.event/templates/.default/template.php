<?php

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle(Loc::getMessage('IPR_PROPOSE_EVENT_TITLE'));

\Bitrix\Main\UI\Extension::load("ui.forms");
\Bitrix\Main\UI\Extension::load("ui.buttons");
\Bitrix\UI\Toolbar\Facade\Toolbar::deleteFavoriteStar();
?>

<div id="ipr-propose-event">
    <form name="ipr-propose-event-form" id="ipr-propose-event-form">
        <label class="label-title" for="category"><?= Loc::getMessage('IPR_PROPOSE_EVENT_CATEGORY') ?></label>
        <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown ui-ctl-w100">
            <div class="ui-ctl-after ui-ctl-icon-angle"></div>
            <select name="category" class="ui-ctl-element">
                <option value="0"><?= Loc::getMessage('IPR_PROPOSE_EVENT_NOT_CATEGORY') ?></option>
                <?php
                foreach ($arResult['EVENT_CATEGORIES'] as $category) {
                    echo "<option value='{$category['ID']}'>{$category['NAME']}</option>";
                }
                ?>
            </select>
        </div>

        <label class="label-title" for="name"><?= Loc::getMessage('IPR_PROPOSE_EVENT_NAME') ?></label>
        <div class="ui-ctl ui-ctl-textbox ui-ctl-inline ui-ctl-w100">
            <input name="name" type="text" class="ui-ctl-element">
        </div>

        <label class="label-title" for="description"><?= Loc::getMessage('IPR_PROPOSE_EVENT_DESCRIPTION') ?></label>
        <div class="ui-ctl ui-ctl-textarea  ui-ctl-w100 ui-ctl-no-resize ui-ctl-xs">
            <textarea name="description" class="ui-ctl-element"></textarea>
        </div>

        <label class="label-title" for="link"><?= Loc::getMessage('IPR_PROPOSE_EVENT_LINK') ?></label>
        <div class="ui-ctl ui-ctl-textbox ui-ctl-inline ui-ctl-w100">
            <input name="link" type="text" class="ui-ctl-element">
        </div>

        <label class="label-title" for="cost"><?= Loc::getMessage('IPR_PROPOSE_EVENT_COST') ?></label>
        <div class="ui-ctl ui-ctl-textbox ui-ctl-inline ui-ctl-w100">
            <input name="cost" type="text" class="ui-ctl-element">
        </div>

        <div class="warning-description <?= count($arResult['MODERATORS']) == 0 ? 'error' : '' ?>">
            <div class="warning-description-icon <?= count($arResult['MODERATORS']) == 0 ? 'error' : '' ?>"></div>
            <div class="warning-description-text">
                <? if (count($arResult['MODERATORS']) == 0) {
                    echo Loc::getMessage('IPR_PROPOSE_EVENT_WARNING_DESCRIPTION_ERROR');
                } else {
                    echo Loc::getMessage('IPR_PROPOSE_EVENT_WARNING_DESCRIPTION', ['#USERS#' => $arResult['MODERATORS_LINK_LIST']]);
                } ?>
            </div>
        </div>

        <div class="ipr-footer-fixed">
            <div class="tasks-form-footer-container">
                <button id="btn-propose-event"
                        type="button"
                        class="ui-btn <?= count($arResult['MODERATORS']) == 0 ? 'ui-btn-disabled' : 'ui-btn-primary' ?>">
                    <?= Loc::getMessage('IPR_PROPOSE_EVENT_BTN_SEND') ?>
                </button>

                <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                        onclick="BX.SidePanel.Instance.getTopSlider().destroy();"
                        id="ipr-cancel">
                    <?= Loc::getMessage('IPR_PROPOSE_EVENT_BTN_CLOSE') ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>)
    BX.Ithive.IPR.IprProposeEvent.init({
        moderatorsCount: <?=count($arResult['MODERATORS'])?>
    })
</script>


