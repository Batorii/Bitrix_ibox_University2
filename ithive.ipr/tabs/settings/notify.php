<?
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

//Уведомления
$im = Option::get("ithive.ipr", "ipr_im", Loc::getMessage("IPR_NOTIFY_OPTIONS_TEXT_DEFAULT"));
$im_push = Option::get("ithive.ipr", "ipr_im_push", Loc::getMessage("IPR_NOTIFY_OPTIONS_PUSH_DEFAULT"));
$im_final = Option::get("ithive.ipr", "ipr_im_final", Loc::getMessage("IPR_NOTIFY_OPTIONS_FINAL_TEXT_DEFAULT"));
$im_final_push = Option::get("ithive.ipr", "ipr_im_final_push", Loc::getMessage("IPR_NOTIFY_OPTIONS_FINAL_PUSH_DEFAULT"));
$im_pis_create = Option::get("ithive.ipr", "im_pis_create", Loc::getMessage("IPR_NOTIFY_OPTIONS_PIS_CREATE_DEFAULT"));
$count_days_before_deadline_date_notify = Option::get("ithive.ipr", "count_days_before_deadline_date_notify");
$im_before_deadline = Option::get("ithive.ipr", "im_before_deadline");
$im_use_general_template_for_all_types = Option::get("ithive.ipr", "im_use_general_template_for_all_types");
$im_on_add_developmental_action = Option::get("ithive.ipr", "im_on_add_developmental_action");
$im_ipr_create = Option::get("ithive.ipr", "im_ipr_create");

?>

<style>
    .option-name {
        display: inline-block;
        width: 30%;
        text-align: right;
        margin-right: 10px;
        vertical-align: top;
    }

    .section-settings-title {
        margin: 10px 0px;
        padding: 8px 70px 10px;
        background-color: #e0e8ea;
        color: #4b6267;
        font-size: 14px;
        font-weight: var(--ui-font-weight-bold);
        text-align: center;
        text-shadow: 0 1px #fff;
    }

    .option-textarea-notify {
        width: 40%;
        resize: none;
    }
</style>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_NOTIFY_OPTIONS_SECTION_REGULAR")?>
</div>

<div class="adm-detail-content-cell-r">
	<label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_TEXT")?></span>
		<textarea class="option-textarea-notify" name="ipr_im" cols="50" rows="5"><?=$im?></textarea>
	</label>
</div>

<div class="adm-detail-content-cell-r">
	<label>
		<span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_PUSH")?></span>
		<textarea class="option-textarea-notify" name="ipr_im_push" cols="50" rows="5"><?=$im_push?></textarea>
	</label>
</div>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_NOTIFY_OPTIONS_SECTION_FINAL")?>
</div>

<div class="adm-detail-content-cell-r">
	<label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_FINAL_TEXT")?></span>
		<textarea class="option-textarea-notify" name="ipr_im_final" cols="50" rows="5"><?=$im_final?></textarea>
	</label>
</div>

<div class="adm-detail-content-cell-r">
	<label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_FINAL_PUSH")?></span>
		<textarea class="option-textarea-notify" name="ipr_im_final_push" cols="50" rows="5"><?=$im_final_push?></textarea>
	</label>
</div>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_NOTIFY_OPTIONS_SECTION_ON_CREATE")?>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_PIS_CREATE")?></span>
        <textarea class="option-textarea-notify" name="im_pis_create" cols="50" rows="5"><?=$im_pis_create?></textarea>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_IPR_CREATE")?></span>
        <textarea class="option-textarea-notify" name="im_ipr_create" cols="50" rows="5"><?=$im_ipr_create?></textarea>
    </label>
</div>

<div class="section-settings-title">
    <?=Loc::getMessage("IPR_NOTIFY_OPTIONS_SECTION_DEVELOPMENTAL_ACTIONS")?>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_ON_ADD_DEVELOPMENTAL_ACTION")?></span>
        <textarea class="option-textarea-notify" name="im_on_add_developmental_action" cols="50" rows="5"><?=$im_on_add_developmental_action?></textarea>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name">
            <img class="option-hint" src="/bitrix/js/main/core/images/hint.gif" style="margin-left: 5px;">
            <?=Loc::getMessage("IPR_NOTIFY_OPTIONS_IM_USE_GENERAL_TEMPLATE_FOR_ALL_TYPES")?>
        </span>
        <input type="checkbox" id="im_use_general_template_for_all_types" name="im_use_general_template_for_all_types" value="Y" class="adm-designed-checkbox" <?=$im_use_general_template_for_all_types == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="im_use_general_template_for_all_types" title=""></label>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_BEFORE_DEADLINE")?></span>
        <textarea class="option-textarea-notify" name="im_before_deadline" cols="50" rows="5"><?=$im_before_deadline?></textarea>
    </label>
</div>

<div class="adm-detail-content-cell-r">
    <label>
        <span class="option-name"><?=Loc::getMessage("IPR_NOTIFY_OPTIONS_IM_COUNT_DAYS_BEFORE_DEADLINE_DATE_NOTIFY")?></span>
        <input type="text" value="<?=$count_days_before_deadline_date_notify?>" name="count_days_before_deadline_date_notify">
    </label>
</div>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
$iprTypeActionsId = CIBlock::GetList([], ["TYPE" => "ku", "CODE" => "ipr_type_actions"])->fetch()["ID"];

$messages["IPR_OPTION_HINT_IM_USE_GENERAL_TEMPLATE_FOR_ALL_TYPES"] = str_replace(
    '#link_ib#',
    '/bitrix/admin/iblock_list_admin.php?IBLOCK_ID=' . $iprTypeActionsId . '&type=ku&lang=ru&find_section_section=0',
    $messages["IPR_OPTION_HINT_IM_USE_GENERAL_TEMPLATE_FOR_ALL_TYPES"]
);

?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.ready(() => {
        let elHintList = document.querySelectorAll('.option-hint')
        elHintList?.forEach(elHint => {
            let optionName = elHint.parentNode.nextElementSibling.name.toUpperCase()
            let hint = new BX.CHint({parent: elHint, hint: BX.message('IPR_OPTION_HINT_' + optionName)});

            BX.bind(elHint, 'mouseover', () => {
                hint.Show()
            })
        })
    })
</script>