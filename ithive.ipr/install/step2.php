<?
/** @global CMain $APPLICATION */
use \Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Loader;
Loc::loadMessages(__FILE__);

\Bitrix\Main\Loader::IncludeModule('calendar');

$sectionList = CCalendarSect::GetList(array("arFilter" => array("CAL_TYPE" => "company_calendar")));
?>

<form action="<?echo $APPLICATION->GetCurPage(); ?>" onsubmit="return validateForm();" name="form2">
    <?echo bitrix_sessid_post(); ?>
    <input type="hidden" name="lang" value="<?echo LANG ?>">
    <input type="hidden" name="id" value="ithive.ipr">
    <input type="hidden" name="install" value="Y">
    <input type="hidden" name="step" value="3">
    <label>
        <input style="display: none;" checked type="checkbox" name="demo" value="Y">
    </label>


    <div id="section_interior" class="adm-detail-content-cell-r" style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center;">
            <span style="display: inline-block; width: 40%; margin-right: 10px; vertical-align: middle;"><?=Loc::getMessage("CHOOSE_SECTION_INTERIOR")?></span>
            <select style="margin-right: 10px;" name="section_interior" class="typeselect">
                <option value=""><?=Loc::getMessage("NOT_CHOSEN")?></option>
                <?foreach ($sectionList as $arSection):?>
                    <option value="<?=$arSection["ID"]?>" ><?=$arSection["NAME"]?></option>
                <?endforeach;?>
            </select>
            <input style="display: none; margin-right: 10px;" type="text" placeholder="<?=Loc::getMessage('CREATE_NEW_PLACEHOLDER')?>" name="input_interior_new" class="input_interior_new">
            <a class="ipr_section_of_events_create" href="#"><?=Loc::getMessage("CREATE_NEW")?></a>
            <a style="display: none;" class="ipr_section_of_events_select" href="#"><?=Loc::getMessage("SELECT_EXISTING")?></a>
            <input style="display: none;" type="checkbox" name="section_interior_new" class="section_interior_new" value="Y">
        </label>
    </div>


    <div id="section_external" class="adm-detail-content-cell-r">
        <label style="display: flex; align-items: center;">
            <span style="display: inline-block; width: 40%; margin-right: 10px; vertical-align: middle;"><?=Loc::getMessage("CHOOSE_SECTION_EXTERNAL")?></span>
            <select style="margin-right: 10px;" name="section_external" class="typeselect">
                <option value=""><?=Loc::getMessage("NOT_CHOSEN")?></option>
                <?foreach ($sectionList as $arSection):?>
                    <option value="<?=$arSection["ID"]?>" ><?=$arSection["NAME"]?></option>
                <?endforeach;?>
            </select>
            <input style="display: none; margin-right: 10px;" placeholder="<?=Loc::getMessage('CREATE_NEW_PLACEHOLDER')?>" type="text" name="input_external_new" class="input_external_new">
            <a class="ipr_section_of_events_create" href="#"><?=Loc::getMessage("CREATE_NEW")?></a>
            <a style="display: none;" class="ipr_section_of_events_select" href="#"><?=Loc::getMessage("SELECT_EXISTING")?></a>
            <input style="display: none;" type="checkbox" name="section_external_new" class="section_external_new" value="Y">
        </label>
    </div>


    <br><br>
    <input  type="submit" name="inst" value="<?echo GetMessage("MOD_INSTALL"); ?>" id="button-install">
</form>

<script>

    //Проверка перед установкой
    function validateForm(){

        //Проверка значений первого блока перед отправкой формы
        if (BX.findChild(BX('section_interior'), {"className": "section_interior_new"}, true).checked) {
            let input_interior_new = BX.findChild(BX('section_interior'), {"className": "input_interior_new"}, true).value.replace(/^\s+|\s+$/g, '');
            if (!input_interior_new) {
                alert('<?=Loc::getMessage("WARNING1")?>');
                return false;
            }
        } else {
            if (BX.findChild(BX('section_interior'), {"className": "typeselect"}, true).value === ''){
                alert('<?=Loc::getMessage("WARNING2")?>');
                return false;
            }
        }

        //Проверка значений второго блока перед отправкой формы
        if (BX.findChild(BX('section_external'), {"className": "section_external_new"}, true).checked) {
            let section_external_new = BX.findChild(BX('section_external'), {"className": "input_external_new"}, true).value.replace(/^\s+|\s+$/g, '');
            if (!section_external_new) {
                alert('<?=Loc::getMessage("WARNING3")?>');
                return false;
            }
        } else {
            if (BX.findChild(BX('section_external'), {"className": "typeselect"}, true).value === ''){
                alert('<?=Loc::getMessage("WARNING4")?>');
                return false;
            }
        }
    }

    BX.ready(function () {

        let nodeSectionInterior = BX('section_interior');
        let nodeSectionExternal = BX('section_external');

        //Обработчики событий первого блока
        BX.bindDelegate(nodeSectionInterior, 'click', {className: 'ipr_section_of_events_create'},
            function () {

                BX.hide(this);
                BX.hide(BX.findChild(nodeSectionInterior, {"className" : "typeselect"}, true));
                BX.show(BX.findChild(nodeSectionInterior, {"className" : "ipr_section_of_events_select"}, true));
                BX.show(BX.findChild(nodeSectionInterior, {"className" : "input_interior_new"}, true));
                BX.findChild(nodeSectionInterior, {"className" : "section_interior_new"}, true).setAttribute('checked', '');
            }
        );

        BX.bindDelegate(nodeSectionInterior, 'click', {className: 'ipr_section_of_events_select'},
            function () {
                BX.hide(this);
                BX.hide(BX.findChild(nodeSectionInterior, {"className" : "input_interior_new"}, true));
                BX.show(BX.findChild(nodeSectionInterior, {"className" : "ipr_section_of_events_create"}, true));
                BX.show(BX.findChild(nodeSectionInterior, {"className" : "typeselect"}, true));
                BX.findChild(nodeSectionInterior, {"className" : "section_interior_new"}, true).removeAttribute('checked', '');

            }
        );

        //Обработчики событий второго блока
        BX.bindDelegate(nodeSectionExternal, 'click', {className: 'ipr_section_of_events_create'},
            function () {

                BX.hide(this);
                BX.hide(BX.findChild(nodeSectionExternal, {"className" : "typeselect"}, true));
                BX.show(BX.findChild(nodeSectionExternal, {"className" : "ipr_section_of_events_select"}, true));
                BX.show(BX.findChild(nodeSectionExternal, {"className" : "input_external_new"}, true));
                BX.findChild(nodeSectionExternal, {"className" : "section_external_new"}, true).setAttribute('checked', '');
            }
        );

        BX.bindDelegate(nodeSectionExternal, 'click', {className: 'ipr_section_of_events_select'},
            function () {
                BX.hide(this);
                BX.hide(BX.findChild(nodeSectionExternal, {"className" : "input_external_new"}, true));
                BX.show(BX.findChild(nodeSectionExternal, {"className" : "ipr_section_of_events_create"}, true));
                BX.show(BX.findChild(nodeSectionExternal, {"className" : "typeselect"}, true));
                BX.findChild(nodeSectionExternal, {"className" : "section_external_new"}, true).removeAttribute('checked', '');

            }
        );

    });
</script>