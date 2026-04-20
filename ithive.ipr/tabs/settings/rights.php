<?
use Bitrix\Main\Config\Option;
use \Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

// Доступ
$groupRights = unserialize(Option::get("ithive.ipr", "ipr_rights", serialize([])));
if ($groupRights === NULL) $groupRights = array();

$arGroups = [];
$dbGroups = \CGroup::GetList(($by="c_sort"), ($order="desc"), []);
while ($arGroup = $dbGroups->Fetch()) {
    if ($arGroup['ID'] == 1) {
        continue;
    }
    $arGroups[] = $arGroup;
}
?>

<div class="adm-detail-content-cell-r">
    <label>
        <span style="display: inline-block; width: 30%;"><?=Loc::getMessage("IPR_RIGHTS_OPTIONS")?></span>
        <select name="ipr_rights[]" multiple="multiple" size="8" class="typeselect">
            <?foreach ($arGroups as $arGroup):?>
                <option value="<?=$arGroup["ID"]?>" <?= in_array($arGroup['ID'], $groupRights) ? "selected" : ""?>><?=$arGroup["NAME"]?></option>
            <?endforeach;?>
        </select>
    </label>
</div>
