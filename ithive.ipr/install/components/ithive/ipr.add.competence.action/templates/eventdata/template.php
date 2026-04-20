<?php

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle($arResult['PAGE_TITLE']);

\Bitrix\Main\UI\Extension::load(['ui.buttons']);

$gridStubText = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_NOT_FOUND_DATES');
$gridStubTextDescription = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_NOT_FOUND_DATES_DESCRIPTION');
$gridStub = <<<EOT
    <div class="main-grid-empty-image event-date-not-found"></div>
    <div class="main-grid-empty-text event-grid-empty-text">$gridStubText</div>
    <div class="main-grid-empty-block-description event-grid-empty-block-description">
        $gridStubTextDescription
    </div>
EOT;
?>

<div id="ipr-add-competence-action-eventdate"
    <div class="grid-select-item-description">
        <?=Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENT_DATE_GRID_SELECT_ITEM_DESCRIPTION')?>
    </div>
<?php
$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
    'GRID_ID' => $arResult['GRID_ID'],
    'COLUMNS' => $arResult['COLUMNS'],
    'ROWS' => $arResult['GRID_ROWS'],
    'STUB' => (count($arResult['GRID_ROWS']) > 0 ? null : $gridStub),
    'SHOW_ROW_CHECKBOXES' => false,
    'AJAX_MODE' => 'Y',
    'AJAX_OPTION_JUMP' => 'N',
    'SHOW_CHECK_ALL_CHECKBOXES' => true,
    'SHOW_ROW_ACTIONS_MENU' => true,
    'SHOW_GRID_SETTINGS_MENU' => false,
    'SHOW_NAVIGATION_PANEL' => false,
    'SHOW_PAGINATION' => false,
    'SHOW_SELECTED_COUNTER' => false,
    'SHOW_TOTAL_COUNTER' => false,
    'SHOW_PAGESIZE' => false,
    'SHOW_ACTION_PANEL' => false,
    'ALLOW_COLUMNS_SORT' => false,
    'ALLOW_COLUMNS_RESIZE' => true,
    'ALLOW_HORIZONTAL_SCROLL' => true,
    'ALLOW_SORT' => true,
    'ALLOW_PIN_HEADER' => true,
    'AJAX_OPTION_HISTORY' => 'N'
])
?>
</div>

<script>
    BX.Ithive.IPR.IprAddCompetenceAction.EventDate.init({})
</script>

