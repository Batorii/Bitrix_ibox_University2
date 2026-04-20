<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$APPLICATION->SetPageProperty('BodyClass',  'pagetitle-toolbar-field-view');

?>

<form class="ll-sum-table-filter" id="ll-sum-table-filter">
    <div class="ll-sum-table-filter-field">
        <label><?=Loc::getMessage("SUM_TBL_DEPT")?></label>
        <select name="department">
            <option value=""><?=Loc::getMessage("SUM_TBL_ALL")?></option>
            <?foreach($arResult['FILTER']['DEPARTMENT'] as $depId => $arDep){?>
                <option value="<?=$depId?>" <?=($_GET['department']==$depId && $_GET['filter_submit']=='y')?'selected':''?>><?=$arDep['NAME']?></option>
            <?}?>
        </select>
    </div>
    <div class="ll-sum-table-filter-field">
        <label><?=Loc::getMessage("SUM_TBL_WORKER")?></label>
        <select name="user">
            <option value=""><?=Loc::getMessage("SUM_TBL_ALL")?></option>
            <?foreach($arResult['FILTER']['USERS'] as $userId => $arUser){?>
                <option value="<?=$userId?>" <?=($_GET['user']==$userId && $_GET['filter_submit']=='y')?'selected':''?>><?=$arUser['LAST_NAME']?> <?=$arUser['NAME']?></option>
            <?}?>
        </select>
    </div>
    <div class="ll-sum-table-filter-field">
        <label><?=Loc::getMessage("SUM_TBL_POSITION")?></label>
        <select name="work_position">
            <option value=""><?=Loc::getMessage("SUM_TBL_ALL")?></option>
            <?foreach($arResult['FILTER']['WORK_POSITION'] as $workPosition){?>
                <option value="<?=$workPosition?>" <?=($_GET['work_position']==$workPosition && $_GET['filter_submit']=='y')?'selected':''?>><?=$workPosition?></option>
            <?}?>
        </select>
    </div>
    <div class="ll-sum-table-filter-field period-block">
        <label><?=Loc::getMessage("SUM_TBL_PERIOD")?></label>
        <input type="text" name="date[from]" value="<?=(!empty($_GET['date']['from']) && $_GET['filter_submit']=='y')?$_GET['date']['from']:''?>" placeholder="<?=Loc::getMessage("SUM_TBL_INPUT_DATE")?>" onclick="BX.calendar({node:this, field:'date[from]', form: 'll-sum-table-filter', bTime: false, value: '<?=(new DateTime())->modify("- 1 month")->format("d.m.Y")?>'});"> -
        <input type="text" name="date[to]" value="<?=(!empty($_GET['date']['to']) && $_GET['filter_submit']=='y')?$_GET['date']['to']:''?>" placeholder="<?=Loc::getMessage("SUM_TBL_INPUT_DATE")?>" onclick="BX.calendar({node:this, field:'date[to]', form: 'll-sum-table-filter', bTime: false, value: '<?=(new DateTime())->format("d.m.Y")?>'});">

        <button class="webform-small-button webform-small-button-accept" name="filter_submit" value="y"><?=Loc::getMessage("SUM_TBL_APPLY")?></button>
        <button class="webform-small-button webform-small-button-decline" name="filter_submit" value="n"><?=Loc::getMessage("SUM_TBL_RESET")?></button>
    </div>
</form>

<table class="ll-sum-table ">
    <thead>
    <tr class="odd">
        <th></th>
        <?
        if (is_array($arResult['COURSES'])){
            foreach($arResult['COURSES'] as $arCourse){?>
                <th colspan="<?=count($arCourse['TESTS'])?>"><?=$arCourse['NAME']?></th>
            <?}}?>
    </tr>
    <tr class="even">
        <th><?=Loc::getMessage("SUM_TBL_DEPT_WORKER")?></th>
        <?
        if (is_array($arResult['COURSES'])){
            foreach($arResult['COURSES'] as $arCourse){?>
                <?foreach($arCourse['TESTS'] as $arTest){?>
                    <th><?=$arTest['NAME']?></th>
                <?}?>
            <?}}?>
    </tr>
    <tr class="odd">
        <th><?=Loc::getMessage("SUM_TBL_SUMM")?></th>
        <?
        if (is_array($arResult['COURSES'])){
            foreach($arResult['COURSES'] as $arCourse){?>
                <?foreach($arCourse['TESTS'] as $arTest){?>
                    <th><?=intval($arResult['SUM_INFO'][$arTest['ID']]['TEST_COMPLETED']).'/'.intval($arResult['SUM_INFO'][$arTest['ID']]['USERS'])?></th>
                <?}?>
            <?}}?>
    </tr>
    </thead>

    <?
    if (is_array($arResult['DEPARTMENT'])){
        foreach($arResult['DEPARTMENT'] as $depId => $arDep){?>

            <tr class="department-row" data-dep="<?=$arDep['ID']?>">
                <td>
                    <label for="dep<?=$arDep['ID']?>">
                        <?if(intval($arDep['DEPTH_LEVEL'])>0){?>
                            <span style="width:<?=intval($arDep['DEPTH_LEVEL'])*20?>px"></span>
                        <?}?>
                        <a class="dep-link" title="<?=Loc::getMessage("SUM_TBL_GO_TO_DEPT")?>" target="_blank" href="/company/structure.php?set_filter_structure=Y&structure_UF_DEPARTMENT=<?=$arDep['ID']?>"></a>
                        <?=$arDep['NAME']?>
                    </label>
                    <input type="checkbox" name="dep<?=$arDep['ID']?>" id="dep<?=$arDep['ID']?>" data-toggle="toggle">
                </td>
                <?foreach($arResult['COURSES'] as $arCourse){?>
                    <?foreach($arCourse['TESTS'] as $arTest){?>
                        <td><?=Loc::getMessage("SUM_TBL_PASSED")?> <?=$arDep['TEST_RESULT'][$arTest['ID']]['TEST_COMPLETED'].'/'.$arDep['TEST_RESULT'][$arTest['ID']]['TEST_PASSED']?></td>
                    <?}?>
                <?}?>
            </tr>
        <?}
    }
    ?>
</table>