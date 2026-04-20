<?php

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle(Loc::getMessage('IPR_PROPOSE_RMACTION_TITLE'));

\Bitrix\Main\UI\Extension::load("ui.forms");
\Bitrix\Main\UI\Extension::load("ui.buttons");

\Bitrix\UI\Toolbar\Facade\Toolbar::deleteFavoriteStar();
?>

<div id="ipr-propose-rmaction">
    <form name="ipr-propose-rmaction-form" id="ipr-propose-rmaction-form">

        <label class="label-title" for="name"><?= Loc::getMessage('IPR_PROPOSE_RMACTION_NAME') ?></label>
        <div class="ui-ctl ui-ctl-textbox ui-ctl-inline ui-ctl-w100">
            <input name="name" type="text" class="ui-ctl-element">
        </div>

        <label class="label-title" for="description"><?= Loc::getMessage('IPR_PROPOSE_RMACTION_DESCRIPTION') ?></label>
        <div class="ui-ctl ui-ctl-textarea  ui-ctl-w100 ui-ctl-no-resize">
            <textarea name="description" class="ui-ctl-element"></textarea>
        </div>

        <div class="warning-description">
            <div class="warning-description-icon"></div>
                <div class="warning-description-text">
                    <?=Loc::getMessage('IPR_PROPOSE_RMACTION_WARNING_DESCRIPTION')?>
                </div>
        </div>

        <div class="ipr-footer-fixed">
            <div class="tasks-form-footer-container">
                <button id="btn-propose-rmaction"
                        type="button"
                        class="ui-btn ui-btn-primary">
                    <?= Loc::getMessage('IPR_PROPOSE_RMACTION_BTN_SEND') ?>
                </button>

                <button class="ui-btn ui-btn-link" href="javascript:void(0)"
                        onclick="BX.SidePanel.Instance.getTopSlider().destroy();"
                        id="ipr-cancel">
                    <?= Loc::getMessage('IPR_PROPOSE_RMACTION_BTN_CLOSE') ?>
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
    BX.Ithive.IPR.IprProposeRmaction.init()
</script>


