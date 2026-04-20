<?
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

$iblockId = CIBlock::GetList([],['CODE'=>'ipr_type_actions'])->Fetch()['ID'];
?>

<div class="adm-detail-content-cell-r">
    <label>
        <span style="display: inline-block; width: 30%;"><?=Loc::getMessage("IPR_ACTIONS_OPTIONS_ADD_STUDENTS_FOR_EVENTS")?></span>
        <input type="checkbox" id="add_students_for_events" name="add_students_for_events" value="Y" class="adm-designed-checkbox" <?=Option::get("ithive.ipr", "add_students_for_events") == "Y" ? "checked" : ""?>>
        <label class="adm-designed-checkbox-label" for="add_students_for_events" title=""></label>
    </label>
</div>

<div style="margin-top: 25px" class="adm-detail-content-cell-r">
    <label>
        <span style="display: inline-block;"><?=Loc::getMessage("IPR_ACTIONS_OPTIONS")?><a target="_blank" href="/bitrix/admin/iblock_list_admin.php?IBLOCK_ID=<?=$iblockId?>&type=ku"><?=Loc::getMessage("IPR_ACTIONS_OPTIONS_LINK")?></a>
        </span>
    </label>
</div>
