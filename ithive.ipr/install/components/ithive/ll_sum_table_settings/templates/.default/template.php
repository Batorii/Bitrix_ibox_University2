<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$APPLICATION->SetPageProperty('BodyClass',  'pagetitle-toolbar-field-view');

?>
<p>
    <button id="llSumTableOpenAll" class="webform-small-button webform-small-button-accept"><?=Loc::getMessage("SUM_TBL_SETTINGS_SHOW_DEPTS")?></button>
</p>
<form action="" method="post">
    <p>
        <input type="submit" class="webform-small-button webform-small-button-accept" name="save" value="<?=Loc::getMessage("SUM_TBL_SETTINGS_SAVE")?>">
    </p>
    <table class="ll-sum-table">
        <thead>
        <tr>
            <th><?=Loc::getMessage("SUM_TBL_SETTINGS_DEPTS")?></th>
        </tr>
        </thead>
        <?foreach($arResult['DEPARTMENTS'] as $depId => $arDep){
            if (!isset($arDep["ID"])) continue;
            ?>
            <tbody class="labels">
            <tr>
                <td<?=(intval($arDep['UF_ACT_LL_TBL'])==1)?' class="active"':''?>>
                    <label for="dep<?=$depId?>">
                        <a class="dep-link" title="<?=Loc::getMessage("SUM_TBL_SETTINGS_GO_TO_DEPTS")?>" target="_blank" href="/company/structure.php?set_filter_structure=Y&structure_UF_DEPARTMENT=<?=$depId?>"></a>
                        <?=$arDep['NAME']?>
                        <?=(intval($arDep['UF_ACT_LL_TBL'])==1)?Loc::getMessage("SUM_TBL_SETTINGS_SHOW_IN_REPORT"):''?>
                    </label>
                    <input type="checkbox" name="dep<?=$depId?>" id="dep<?=$depId?>" data-toggle="toggle">
                </td>
            </tr>
            </tbody>
            <tbody class="hide" style="display: none;">
            <tr>
                <td>
                    <p>
                        <label for="dep_active_<?=$depId?>"><?=Loc::getMessage("SUM_TBL_SETTINGS_SHOW_DEPT_IN_SUM")?></label>
                        <input type="hidden" value="0" name="dep[<?=$depId?>][active]">
                        <input type="checkbox" value="1" id="dep_active_<?=$depId?>" name="dep[<?=$depId?>][active]" <?=(intval($arDep['UF_ACT_LL_TBL'])==1)?'checked':''?>>
                    </p>
                    <p>
                        <label for="dep_pos_<?=$depId?>"><?=Loc::getMessage("SUM_TBL_SETTINGS_SHOW_WORKERS_POSITIONS")?></label>
                        <br><br>
                        <input type="hidden" value="" name="dep[<?=$depId?>][position][]">
                        <select id="dep_pos_<?=$depId?>" name="dep[<?=$depId?>][position][]" data-placeholder="<?=Loc::getMessage("SUM_TBL_SETTINGS_POSITIONS_CHOOSE")?>" multiple>
                            <?foreach($arDep['POSITIONS'] as $pos){?>
                                <option value="<?=$pos?>" <?=(is_array($arDep['UF_POS_LL_TBL']) && in_array($pos, $arDep['UF_POS_LL_TBL']))?'selected':''?>><?=$pos?></option>
                            <?}?>
                        </select>
                        <br>
                        <small><?=Loc::getMessage("SUM_TBL_SETTINGS_DESC")?></small>
                    </p>
                </td>
            </tr>
            </tbody>
        <?}?>
    </table>
    <p>
        <input type="submit" class="webform-small-button webform-small-button-accept" name="save" value="<?=Loc::getMessage("SUM_TBL_SETTINGS_SAVE")?>">
    </p>
</form>
<?php
$APPLICATION->IncludeComponent(
    "bitrix:main.pagenavigation",
    "",
    array(
        "NAV_OBJECT" => $arResult['NAV'],
        "SEF_MODE" => "N",
    ),
    false
);
?>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
</script>