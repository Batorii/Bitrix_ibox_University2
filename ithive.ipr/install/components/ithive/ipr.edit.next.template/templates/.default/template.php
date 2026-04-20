<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle(Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_TITLE"));

\Bitrix\Main\UI\Extension::load("ui.forms");
\Bitrix\Main\UI\Extension::load('ui.entity-selector');
?>

<div class="next-template-content">
    <div style="margin-bottom: 15px;"><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_DESCRIPTION")?></div>

    <div class="label-title"><?= Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_SELECT_TEMPLATE")?></div>
    <input id="input-next-template"
           type="hidden"
           name="next-template"
           value="<?=(empty($arResult["PROGRAM_DATA"]["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"])) ? '0' : $arResult["PROGRAM_DATA"]["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"]?>"/>
    <div id="next-template"></div>


    <div class="select-term" id="select-term">
        <div class="select-period">
            <div class="label-title">
                <label for="term"><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_SELECT_TERM")?></label>
            </div>
            <div class="ui-ctl ui-ctl-after-icon ui-ctl-dropdown">
                <div class="ui-ctl-after ui-ctl-icon-angle"></div>
                <select class="ui-ctl-element" name="term" id="period-selector" onchange="">
                </select>
            </div>
        </div>
        <div class="view-date-close">
            <div class="label-title">
                <label><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_DATE_CLOSE")?></label>
            </div>
            <div class="ui-ctl ui-ctl-after-icon ui-ctl-datetime ui-ctl-w100">
                <div class="ui-ctl-after ui-ctl-icon-calendar"></div>
                <div class="ui-ctl-element"><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_DATE_CLOSE_TEXT")?></div>
            </div>
        </div>
    </div>


    <div class="next-template-warning">
        <div class="next-template-warning-icon"></div>
        <?= Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_WARNING_TEXT")?>
    </div>
</div>

<div class="ipr-footer-fixed">
    <div class="tasks-form-footer-container">
        <button type="button" id="ipr-submit-create" class="ui-btn ui-btn-primary"><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_BTN_SAVE")?></button>
        <button class="ui-btn ui-btn-link" type="button" id="ipr-cancel" ><?=Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_BTN_CLOSE")?></button>
    </div>
</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>

<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>)

    BX.Ithive.Ipr.IprEditNextTemplate.init(
        <?=CUtil::PhpToJSObject($arResult["DEVELOPMENT_TEMPLATES"]);?>,
        <?=CUtil::PhpToJSObject($arResult["PERIODS_DATA"]);?>,
        '<?=$arResult["PROGRAM_DATA"]["PROPERTY_NEXT_PROGRAM_DATE_VALUE"]?>',
        <?=$arResult["PROGRAM_DATA"]["ID"]?>
    )
</script>