<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$APPLICATION->SetTitle(Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_TITLE'));

\Bitrix\Main\Loader::includeModule('ui');

\Bitrix\UI\Toolbar\Facade\Toolbar::addFilter([
    'GRID_ID' => $arResult['GRID_ID'],
    'FILTER_ID' => $arResult['FILTER_ID'],
    'FILTER' => $arResult['FILTER_FIELDS'],
    'ENABLE_LIVE_SEARCH' => true,
    'ENABLE_LABEL' => true,
    'FILTER_PRESETS' => $arResult['FILTER_PRESETS']
]);

\Bitrix\UI\Toolbar\Facade\Toolbar::deleteFavoriteStar();

$gridStubText = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_DATE_GRID_NOT_FOUND_DATES');
$gridStubTextDescription = Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_DATE_GRID_NOT_FOUND_DATES_DESCRIPTION');
$gridStub = <<<EOT
    <div class="main-grid-empty-image event-date-not-found"></div>
    <div class="main-grid-empty-text event-grid-empty-text">$gridStubText</div>
    <div class="main-grid-empty-block-description event-grid-empty-block-description">
        $gridStubTextDescription
    </div>
EOT;
?>

<div class="grid-select-item-description">
    <?=Loc::getMessage('IPR_ADD_COMPETENCE_ACTION_EVENTS_GRID_SELECT_ITEM_DESCRIPTION')?>
</div>

<?php
$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
    'GRID_ID' => $arResult['GRID_ID'],
    'COLUMNS' => $arResult['COLUMNS'],
    'ROWS' => $arResult['GRID_ROWS'],
    'STUB' => (count($arResult['GRID_ROWS']) > 0 ? null : $gridStub),
    'SHOW_ROW_CHECKBOXES' => false,
    'NAV_OBJECT' => $arResult['NAV'],
    'AJAX_MODE' => 'Y',
    'PAGE_SIZES' => [
        ['NAME' => '5', 'VALUE' => '5'],
        ['NAME' => '10', 'VALUE' => '10'],
        ['NAME' => '20', 'VALUE' => '20'],
    ],
    'AJAX_OPTION_JUMP' => 'N',
    'SHOW_CHECK_ALL_CHECKBOXES' => true,
    'SHOW_ROW_ACTIONS_MENU' => true,
    'SHOW_GRID_SETTINGS_MENU' => true,
    'SHOW_NAVIGATION_PANEL' => true,
    'SHOW_PAGINATION' => true,
    'SHOW_SELECTED_COUNTER' => false,
    'SHOW_TOTAL_COUNTER' => false,
    'SHOW_PAGESIZE' => true,
    'SHOW_ACTION_PANEL' => true,
    'ALLOW_COLUMNS_SORT' => true,
    'ALLOW_COLUMNS_RESIZE' => true,
    'ALLOW_HORIZONTAL_SCROLL' => true,
    'ALLOW_SORT' => true,
    'ALLOW_PIN_HEADER' => true,
    'AJAX_OPTION_HISTORY' => 'N'
]);

?>

<script>
    const params = {
        ajaxPath: '<?=$this->GetFolder()?>' + '/eventdata.php',
    }

    BX.Ithive.IPR.IprAddCompetenceAction.Events.init(params)
</script>
