<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\Extension;
use Bitrix\UI\Buttons\Button;

Extension::load([
    'ajax',
    'ui.buttons',
    'ui.buttons.icons',
    'ui.hint',
    'ui.forms',
    'ui.notification',
]);

$item = $arResult['item'];
?>
<input type="hidden" id="ID" value="<?=$item['id'] ?: ''?>">
<div class="field field-NAME">
    <div class="label-title">
        <label for="NAME"><?=Loc::getMessage('IPA_NAME')?></label>
    </div>
    <div class="ui-ctl ui-ctl-textbox" style="width: 100%; display: block;">
        <input type="text" id="NAME" name="NAME" class="ui-ctl-element" value="<?=$item['name'] ?: ''?>">
    </div>
</div>
<div class="field field-DESCRIPTION">
    <div class="label-title">
        <label for="DESCRIPTION"><?=Loc::getMessage('IPA_DESCRIPTION')?></label>
    </div>
    <div class="ui-ctl ui-ctl-textarea" style="width: 100%; display: block;">
        <textarea id="DESCRIPTION" name="DESCRIPTION" class="ui-ctl-element"><?=$item['description'] ?: ''?></textarea>
    </div>
</div>
<div class="ipr-competency-table-title"><?=Loc::getMessage('IPA_COMPETENCE_BINDING')?></div>
<?php
$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', $arResult['grid']);
?>
<?php
ob_start();
?>
<div class="ipr-actions-panel">
    <?=(new Button([
        'text' => Loc::getMessage('SAVE'),
        'className' => 'ui-btn-success',
        'dataset' => [
            'id' => 'save-button',
        ],
    ]))->render()?>
    <?=(new Button([
        'text' => Loc::getMessage('CANCEL'),
        'className' => 'ui-btn-link',
        'dataset' => [
            'id' => 'cancel-button',
        ],
    ]))->render()?>
</div>
<?php
$content = ob_get_contents();
ob_end_clean();
$APPLICATION->AddViewContent('below_page', $content);
?>
<script>
    BX.ready(function () {
        window.obIndicatorEdit = new BX.Ithive.Ipr.Indicator.Edit();
    });
</script>