<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
\CJSCore::init(["sidepanel", 'ui.fontawesome4', 'ui.fontawesome6']);

Asset::getInstance()->addCss('/bitrix/components/ithive/ipr.competencies.view/templates/.default/style.css');

$APPLICATION->IncludeComponent('bitrix:main.ui.grid', '', [
    'GRID_ID' => "list_templates",
    'COLUMNS' => $arResult["COLUMNS"],
    'ROWS' => $arResult["GRID_ROWS"],
    'SHOW_ROW_CHECKBOXES' => false,
    'NAV_OBJECT' => $arResult["NAV_OBJECT"],
    'AJAX_MODE' => 'Y',
    'AJAX_ID' => \CAjax::getComponentID('bitrix:main.ui.grid', '.default', ''),
    'PAGE_SIZES' => [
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
    'SHOW_TOTAL_COUNTER' => true,
    'SHOW_PAGESIZE' => true,
    'SHOW_ACTION_PANEL' => true,
    'ALLOW_COLUMNS_SORT' => true,
    'ALLOW_COLUMNS_RESIZE' => true,
    'ALLOW_HORIZONTAL_SCROLL' => true,
    'ALLOW_SORT' => true,
    'ALLOW_PIN_HEADER' => true,
    'AJAX_OPTION_HISTORY' => 'N',
    'ACTION_PANEL' => [],
    'TOTAL_ROWS_COUNT'=>$arResult['NAV_OBJECT']->getRecordCount()
]);
?>

<?php
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
    BX.message(<?=CUtil::PhpToJSObject($messages)?>);
    BX.IPRProgramTemplates.init();
</script>
